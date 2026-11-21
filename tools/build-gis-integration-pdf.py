#!/usr/bin/env python3
"""Render the GIS Integration Guide component to a small, self-contained PDF."""

from html.parser import HTMLParser
from pathlib import Path
import re
import subprocess
import textwrap


SITE = Path(__file__).resolve().parents[1]
SOURCE = SITE / "Root" / "HTML" / "Component" / "GIS_Integration.php"
OUTPUT = SITE / "Root" / "Resource" / "gis-integration-guide.pdf"
PAGE_W, PAGE_H = 595, 842
LEFT, RIGHT = 48, 48
CONTENT_W = PAGE_W - LEFT - RIGHT
BOTTOM = 62


class GuideParser(HTMLParser):
    def __init__(self):
        super().__init__(convert_charrefs=True)
        self.blocks = []
        self.mode = None
        self.buffer = []
        self.in_intro = 0
        self.skip = 0
        self.card = None
        self.card_field = None
        self.pending_option = ""
        self.link_url = None

    def handle_starttag(self, tag, attrs):
        attrs = dict(attrs)
        classes = attrs.get("class", "").split()
        if self.skip:
            self.skip += 1
            return
        if tag == "footer" and "gis-guide-footer" in classes:
            self.skip = 1
            return
        if tag == "a" and "gis-guide-button" in classes:
            self.skip = 1
            return
        if tag == "a" and "gis-guide-booking-link" in classes:
            self.flush()
            self.mode = "link"
            self.link_url = attrs["href"]
        if tag == "header" and "gis-guide-intro" in classes:
            self.in_intro += 1
        if tag == "div" and "gis-guide-card" in classes:
            self.flush()
            self.card = {"title": "", "body": ""}
        elif tag == "strong" and self.card is not None:
            self.card_field = "title"
        elif tag == "span" and self.card is not None:
            self.card_field = "body"
        elif tag == "div" and "gis-guide-option-number" in classes:
            self.flush()
            self.mode = "option_number"
            self.buffer = []
        elif tag == "p":
            self.flush()
            self.mode = "eyebrow" if "gis-guide-eyebrow" in classes else ("lead" if "gis-guide-lead" in classes else "p")
            self.buffer = []
        elif tag == "h2":
            self.flush()
            self.mode = "hero" if self.in_intro else "h2"
            self.buffer = []
        elif tag == "h3":
            self.flush()
            self.mode = "h3"
            self.buffer = []
        elif tag == "li":
            self.flush()
            self.mode = "li"
            self.buffer = []
        elif tag == "pre":
            self.flush()
            self.mode = "code"
            self.buffer = []
        elif tag == "input":
            value = (attrs.get("value") or "").strip()
            if value:
                self.flush()
                self.blocks.append(("code", value))
        elif tag == "br" and self.mode:
            self.buffer.append("\n")

    def handle_endtag(self, tag):
        if self.skip:
            self.skip -= 1
            return
        if tag in ("p", "h2", "h3", "li", "pre") or (tag == "a" and self.mode == "link"):
            self.flush()
        elif tag == "strong" and self.card is not None:
            self.card_field = None
        elif tag == "span" and self.card is not None:
            self.card_field = None
        elif tag == "div" and self.mode == "option_number":
            self.flush()
        elif tag == "div" and self.card is not None:
            self.blocks.append(("card", self.card["title"].strip(), self.card["body"].strip()))
            self.card = None
        elif tag == "header" and self.in_intro:
            self.in_intro -= 1

    def handle_data(self, data):
        if self.skip:
            return
        if self.card is not None and self.card_field:
            self.card[self.card_field] += data
        elif self.mode:
            self.buffer.append(data)

    def flush(self):
        if not self.mode:
            return
        value = "".join(self.buffer)
        if self.mode == "code":
            value = value.strip("\n")
        else:
            value = re.sub(r"\s+", " ", value).strip()
        mode = self.mode
        self.mode, self.buffer = None, []
        if not value:
            return
        if mode == "option_number":
            self.pending_option = value
            return
        if mode == "link":
            self.blocks.append((mode, value, self.link_url))
            self.link_url = None
            return
        if mode == "h3" and self.pending_option:
            value = self.pending_option + "   " + value
            self.pending_option = ""
        self.blocks.append((mode, value))


def clean_text(value):
    replacements = {
        "\u2018": "'", "\u2019": "'", "\u201c": '"', "\u201d": '"',
        "\u2013": "-", "\u2014": "-", "\u2011": "-", "\u00a0": " ",
        "\u2022": "*", "\u00b7": "-", "\u2192": "->",
    }
    for old, new in replacements.items():
        value = value.replace(old, new)
    return value.encode("ascii", "replace").decode("ascii")


def pdf_string(value):
    value = clean_text(value)
    return "(" + value.replace("\\", "\\\\").replace("(", "\\(").replace(")", "\\)") + ")"


class PdfGuide:
    def __init__(self):
        self.pages = []
        self.links = []
        self.commands = []
        self.cursor = 88
        self.new_page()

    def rect(self, x, top, w, h, color, stroke=None):
        r, g, b = color
        self.commands.append(f"{r:.3f} {g:.3f} {b:.3f} rg")
        if stroke:
            sr, sg, sb = stroke
            self.commands.append(f"{sr:.3f} {sg:.3f} {sb:.3f} RG 0.7 w")
        self.commands.append(f"{x:.1f} {PAGE_H-top-h:.1f} {w:.1f} {h:.1f} re " + ("B" if stroke else "f"))

    def line(self, x1, top1, x2, top2, color, width=0.7):
        r, g, b = color
        self.commands.append(f"{r:.3f} {g:.3f} {b:.3f} RG {width:.1f} w {x1:.1f} {PAGE_H-top1:.1f} m {x2:.1f} {PAGE_H-top2:.1f} l S")

    def text(self, value, x, top, size=10, font="F1", color=(0.15, 0.21, 0.24)):
        value = clean_text(value)
        r, g, b = color
        y = PAGE_H - top - size
        self.commands.append(f"{r:.3f} {g:.3f} {b:.3f} rg BT /{font} {size:.1f} Tf 1 0 0 1 {x:.1f} {y:.1f} Tm {pdf_string(value)} Tj ET")

    def new_page(self):
        if self.commands:
            self.pages.append("\n".join(self.commands))
        self.commands = []
        self.links.append([])
        number = len(self.pages) + 1
        self.rect(LEFT, 31, CONTENT_W, 2, (0.08, 0.52, 0.61))
        self.text("WOLO CODE", LEFT, 40, 10, "F2", (0.08, 0.45, 0.54))
        self.text("GIS INTEGRATION GUIDE  |  CLIENT BRIEF", LEFT + 94, 40, 8, "F2", (0.38, 0.46, 0.49))
        self.line(LEFT, 64, PAGE_W-RIGHT, 64, (0.82, 0.87, 0.88))
        self.line(LEFT, 803, PAGE_W-RIGHT, 803, (0.82, 0.87, 0.88))
        self.text("wolo.codes  |  evaluation guide", LEFT, 813, 8, "F1", (0.38, 0.46, 0.49))
        self.text(f"{number}", PAGE_W-RIGHT-7, 813, 8, "F2", (0.08, 0.45, 0.54))
        self.cursor = 84

    def ensure(self, height):
        if self.cursor + height > PAGE_H - BOTTOM:
            self.new_page()

    def wrapped(self, value, width):
        value = clean_text(value)
        return textwrap.wrap(value, width=width, break_long_words=True, break_on_hyphens=False) or [""]

    def render(self, block):
        kind = block[0]
        if kind == "link":
            _, label, url = block
            self.ensure(20)
            self.text(label, LEFT, self.cursor, 9.5, "F2", (0.08, 0.45, 0.54))
            top = PAGE_H - self.cursor
            right = LEFT + len(label) * 6
            self.links[-1].append(
                f"<< /Type /Annot /Subtype /Link /Rect [{LEFT} {top-12:.1f} {right} {top:.1f}] "
                f"/Border [0 0 0] /A << /S /URI /URI {pdf_string(url)} >> >>"
            )
            self.cursor += 20
            return
        if kind in ("hero", "h2", "h3", "eyebrow"):
            value = block[1]
            if kind == "hero":
                lines = self.wrapped(value, 51)
                self.ensure(24 + len(lines)*27)
                self.cursor += 5
                for line in lines:
                    self.text(line, LEFT, self.cursor, 21, "F2", (0.12, 0.21, 0.24))
                    self.cursor += 26
                self.cursor += 7
            elif kind == "h2":
                self.ensure(76)
                self.cursor += 9
                self.text(value, LEFT, self.cursor, 14, "F2", (0.08, 0.45, 0.54))
                self.cursor += 23
                self.line(LEFT, self.cursor, LEFT+42, self.cursor, (0.08, 0.52, 0.61), 1.5)
                self.cursor += 9
            elif kind == "h3":
                self.ensure(65)
                self.cursor += 3
                self.text(value, LEFT, self.cursor, 10.5, "F2", (0.15, 0.21, 0.24))
                self.cursor += 17
            else:
                self.ensure(16)
                self.text(value.upper(), LEFT, self.cursor, 8, "F2", (0.08, 0.45, 0.54))
                self.cursor += 13
            return

        if kind == "card":
            title, body = block[1], block[2]
            lines = self.wrapped(body, 80)
            height = 17 + 11*len(lines)
            self.ensure(height + 5)
            self.rect(LEFT, self.cursor, CONTENT_W, height, (0.96, 0.98, 0.985), (0.84, 0.89, 0.90))
            self.text(title, LEFT+11, self.cursor+7, 9.2, "F2", (0.08, 0.45, 0.54))
            for i, line in enumerate(lines):
                self.text(line, LEFT+99, self.cursor+7+i*11, 8.5, "F1", (0.31, 0.39, 0.42))
            self.cursor += height + 5
            return

        if kind == "code":
            lines = []
            for line in block[1].splitlines():
                lines.extend(self.wrapped(line, 96))
            if not lines:
                return
            height = 12 + len(lines)*10.8
            self.ensure(height + 6)
            self.rect(LEFT, self.cursor, CONTENT_W, height, (0.95, 0.97, 0.98), (0.84, 0.89, 0.90))
            for i, line in enumerate(lines):
                self.text(line, LEFT+10, self.cursor+6+i*10.8, 7.6, "F3", (0.16, 0.24, 0.27))
            self.cursor += height + 7
            return

        value = block[1]
        if kind == "li":
            lines = self.wrapped(value, 88)
            height = 4 + len(lines)*13
            self.ensure(height)
            self.text("-", LEFT+3, self.cursor, 9.5, "F2", (0.08, 0.45, 0.54))
            for i, line in enumerate(lines):
                self.text(line, LEFT+15, self.cursor+i*13, 9.2, "F1")
            self.cursor += height + 3
            return

        lines = self.wrapped(value, 96 if kind == "lead" else 98)
        size = 10 if kind == "lead" else 9.2
        leading = 15 if kind == "lead" else 13
        height = len(lines)*leading + 4
        self.ensure(height)
        for i, line in enumerate(lines):
            color = (0.38, 0.46, 0.49) if kind == "lead" else (0.15, 0.21, 0.24)
            self.text(line, LEFT, self.cursor+i*leading, size, "F1", color)
        self.cursor += height + 4

    def save(self):
        if self.commands:
            self.pages.append("\n".join(self.commands))
        objects = [None] * 6
        objects[1] = b"<< /Type /Catalog /Pages 2 0 R >>"
        objects[2] = b""
        objects[3] = b"<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>"
        objects[4] = b"<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold >>"
        objects[5] = b"<< /Type /Font /Subtype /Type1 /BaseFont /Courier >>"
        page_refs = []
        for index, stream in enumerate(self.pages):
            page_id = 6 + index*2
            content_id = page_id + 1
            page_refs.append(f"{page_id} 0 R")
            stream_bytes = stream.encode("ascii", "replace")
            annotations = f" /Annots [{' '.join(self.links[index])}]" if self.links[index] else ""
            objects.append((f"<< /Type /Page /Parent 2 0 R /MediaBox [0 0 {PAGE_W} {PAGE_H}] /Resources << /Font << /F1 3 0 R /F2 4 0 R /F3 5 0 R >> >> /Contents {content_id} 0 R{annotations} >>").encode("ascii"))
            objects.append(b"<< /Length " + str(len(stream_bytes)).encode("ascii") + b" >>\nstream\n" + stream_bytes + b"\nendstream")
        objects[2] = (f"<< /Type /Pages /Kids [{' '.join(page_refs)}] /Count {len(self.pages)} >>").encode("ascii")
        output = bytearray(b"%PDF-1.4\n%\xe2\xe3\xcf\xd3\n")
        offsets = [0]
        for obj_id in range(1, len(objects)):
            offsets.append(len(output))
            output.extend(f"{obj_id} 0 obj\n".encode("ascii"))
            output.extend(objects[obj_id])
            output.extend(b"\nendobj\n")
        xref_at = len(output)
        output.extend(f"xref\n0 {len(objects)}\n0000000000 65535 f \n".encode("ascii"))
        for offset in offsets[1:]:
            output.extend(f"{offset:010d} 00000 n \n".encode("ascii"))
        output.extend(f"trailer\n<< /Size {len(objects)} /Root 1 0 R >>\nstartxref\n{xref_at}\n%%EOF\n".encode("ascii"))
        OUTPUT.write_bytes(output)


def main():
    parser = GuideParser()
    parser.feed(subprocess.check_output(["php", str(SOURCE)], encoding="utf-8"))
    parser.close()
    renderer = PdfGuide()
    for block in parser.blocks:
        renderer.render(block)
    renderer.save()
    print(f"Wrote {OUTPUT} ({OUTPUT.stat().st_size:,} bytes; {len(renderer.pages)} pages)")


if __name__ == "__main__":
    main()
