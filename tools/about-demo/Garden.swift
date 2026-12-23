// Zoom from the four gates to the same Glass House crop as the airport dissolve.
import AppKit

let resources = URL(fileURLWithPath: #filePath).deletingLastPathComponent()
    .appendingPathComponent("../../Root/Resource")
let output = URL(fileURLWithPath: CommandLine.arguments[1])
let garden = NSImage(contentsOf: resources.appendingPathComponent("About/lalbagh-gates.jpg"))!
let svg = try String(contentsOf: resources.appendingPathComponent("logo_full.svg"), encoding: .utf8)
    .replacingOccurrences(of: "-55 -18 228 100", with: "-165 -18 430 100")
let logo = NSImage(data: Data(svg.utf8))!
let teal = NSColor(srgbRed: 0.012, green: 0.12, blue: 0.16, alpha: 1)
let accent = NSColor(srgbRed: 0.67, green: 0.96, blue: 0.96, alpha: 1)

func ease(_ progress: Double) -> Double {
    (1 - cos(.pi * min(1, max(0, progress)))) / 2
}

func line(_ text: String, size: CGFloat, top: CGFloat, opacity: CGFloat, color: NSColor = .white, tracking: CGFloat = -3.5, weight: NSFont.Weight = .bold) {
    let style: [NSAttributedString.Key: Any] = [
        .font: NSFont.systemFont(ofSize: size, weight: weight),
        .kern: tracking, .strokeWidth: weight == .bold ? -1.2 : 0, .foregroundColor: color.withAlphaComponent(opacity)
    ]
    let bounds = text.size(withAttributes: style)
    text.draw(at: NSPoint(x: (1080 - bounds.width) / 2,
                          y: 1924 - top - bounds.height - 32 * (1 - opacity)), withAttributes: style)
}

for frame in 0...193 {
    try autoreleasepool {
        let bitmap = NSBitmapImageRep(bitmapDataPlanes: nil, pixelsWide: 1080, pixelsHigh: 1920,
            bitsPerSample: 8, samplesPerPixel: 4, hasAlpha: true, isPlanar: false,
            colorSpaceName: .deviceRGB, bytesPerRow: 0, bitsPerPixel: 0)!
        NSGraphicsContext.current = NSGraphicsContext(bitmapImageRep: bitmap)
        NSGraphicsContext.current?.imageInterpolation = .high
        teal.setFill()
        NSRect(x: 0, y: 0, width: 1080, height: 1920).fill()
        let n = Double(frame)
        let zoom = ease((n - 39) / 120)
        let width = 1080 * pow(6.4, zoom)
        let height = width / 2
        let x = 540 - width * (0.5 + 0.093 * zoom)
        let y = 1020 - 210 * zoom - height / 2
        let frameRect = NSRect(x: x, y: y, width: width, height: height)
        garden.draw(in: frameRect)
        // Scale just the pin around its tip so it stays anchored to the path.
        let tip = NSPoint(x: x + width * 0.593, y: y + height * 0.52)
        let breath = 1 + 0.0325 * (1 - cos(2 * .pi * n / 108))
        NSGraphicsContext.saveGraphicsState()
        let transform = NSAffineTransform()
        transform.translateX(by: tip.x, yBy: tip.y)
        transform.scale(by: breath)
        transform.translateX(by: -tip.x, yBy: -tip.y)
        transform.concat()
        let pin = NSBezierPath(ovalIn: NSRect(x: tip.x - width * 0.020,
            y: tip.y + width * 0.018, width: width * 0.04, height: width * 0.04))
        pin.move(to: tip)
        pin.line(to: NSPoint(x: tip.x - width * 0.018, y: tip.y + width * 0.03))
        pin.line(to: NSPoint(x: tip.x + width * 0.018, y: tip.y + width * 0.03))
        pin.close()
        pin.addClip()
        garden.draw(in: frameRect)
        NSGraphicsContext.restoreGraphicsState()
        // Feather the landscape edges into the portrait title and caption areas.
        let shade = NSGradient(starting: teal, ending: teal.withAlphaComponent(0))!
        let feather = 46 + 350 * zoom
        shade.draw(in: NSRect(x: 0, y: y - 1, width: 1080, height: feather), angle: 90)
        shade.draw(in: NSRect(x: 0, y: y + height - feather + 1, width: 1080, height: feather), angle: -90)
        let shadow = NSGradient(starting: teal.withAlphaComponent(0.96), ending: teal.withAlphaComponent(0))!
        shadow.draw(in: NSRect(x: 0, y: 0, width: 1080, height: 900), angle: 90)
        shadow.draw(in: NSRect(x: 0, y: 1100, width: 1080, height: 820), angle: -90)
        logo.draw(in: NSRect(x: 350, y: 1748, width: 380, height: 90))
        let headings = 1 - ease((n - 166) / 13)
        let title = headings * ease((n - 6) / 12)
        line("“Meet me at", size: 98, top: 244, opacity: title)
        line("the park”", size: 132, top: 346, opacity: title, color: accent)
        let location = ease((n - 26) / 12) * (1 - ease((n - 99) / 24))
        NSGraphicsContext.saveGraphicsState()
        let shadowText = NSShadow()
        shadowText.shadowColor = NSColor.black.withAlphaComponent(0.8)
        shadowText.shadowBlurRadius = 6
        shadowText.shadowOffset = NSSize(width: 0, height: -2)
        shadowText.set()
        line("Lalbagh Botanical Garden, Bengaluru", size: 40, top: 551,
             opacity: location, color: NSColor(white: 0.92, alpha: 1), tracking: 0, weight: .medium)
        NSGraphicsContext.restoreGraphicsState()
        let scale = headings * ease((n - 53) / 12)
        line("One address.", size: 82, top: 1225, opacity: scale)
        line("Hundreds of", size: 82, top: 1314, opacity: scale)
        line("meeting spots", size: 82, top: 1403, opacity: scale)
        line("But where exactly?", size: 98, top: 1545, opacity: headings * ease((n - 134) / 12), color: accent)
        NSGraphicsContext.current = nil
        try bitmap.representation(using: .jpeg, properties: [.compressionFactor: 0.98])!
            .write(to: output.appendingPathComponent(String(format: "garden-%03d.jpg", frame)))
    }
}
