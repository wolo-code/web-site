// Render the lower part of the Demo End Card at 30 fps.
import AppKit

let resources = URL(fileURLWithPath: #filePath).deletingLastPathComponent()
    .appendingPathComponent("../../Root/Resource")
let output = URL(fileURLWithPath: CommandLine.arguments[1])
let play = NSImage(contentsOf: resources.appendingPathComponent("Google-Play-badge.svg"))!
let apple = NSImage(contentsOf: resources.appendingPathComponent("Apple-App-Store-badge.svg"))!
let teal = NSColor(srgbRed: 0.03, green: 0.43, blue: 0.48, alpha: 1)
let paper = NSColor(srgbRed: 0.955, green: 0.98, blue: 0.98, alpha: 1)

func label(_ text: String, _ size: CGFloat, _ x: CGFloat, _ y: CGFloat, _ color: NSColor) {
    let style: [NSAttributedString.Key: Any] = [
        .font: NSFont.systemFont(ofSize: size, weight: .semibold), .foregroundColor: color
    ]
    let width = text.size(withAttributes: style).width
    text.draw(at: NSPoint(x: x - width / 2, y: y), withAttributes: style)
}

func sparkle(_ x: CGFloat, _ y: CGFloat, _ radius: CGFloat) {
    NSGraphicsContext.saveGraphicsState()
    let glow = NSShadow()
    glow.shadowColor = .cyan
    glow.shadowBlurRadius = 15
    glow.shadowOffset = .zero
    glow.set()
    let star = NSBezierPath()
    star.move(to: NSPoint(x: x, y: y + radius))
    for (dx, dy) in [(1.0,0.0), (0,-1), (-1,0), (0,1)] {
        star.curve(to: NSPoint(x: x + dx * radius, y: y + dy * radius),
                   controlPoint1: NSPoint(x: x, y: y), controlPoint2: NSPoint(x: x, y: y))
    }
    NSColor.white.setFill()
    star.fill()
    NSGraphicsContext.restoreGraphicsState()
}

for frame in 0..<135 {
    try autoreleasepool {
        let bitmap = NSBitmapImageRep(bitmapDataPlanes: nil, pixelsWide: 1080, pixelsHigh: 540,
            bitsPerSample: 8, samplesPerPixel: 4, hasAlpha: true, isPlanar: false,
            colorSpaceName: .deviceRGB, bytesPerRow: 0, bitsPerPixel: 0)!
        NSGraphicsContext.current = NSGraphicsContext(bitmapImageRep: bitmap)
        paper.setFill()
        NSRect(x: 0, y: 0, width: 1080, height: 440).fill()
        NSGradient(starting: paper, ending: paper.withAlphaComponent(0))!
            .draw(in: NSRect(x: 0, y: 439, width: 1080, height: 101), angle: 90)
        teal.setFill()
        NSBezierPath(roundedRect: NSRect(x: 90, y: 306, width: 900, height: 136),
                     xRadius: 68, yRadius: 68).fill()
        label("www.wolo.codes", 76, 540, 333, .white)
        play.draw(in: NSRect(x: 90, y: 128, width: 432, height: 128))
        apple.draw(in: NSRect(x: 558, y: 128, width: 432, height: 128),
                   from: .zero, operation: .sourceOver, fraction: 0.56)
        label("iOS coming soon", 38, 774, 64, teal)
        for (start, x, y) in [(10,166,442), (28,914,306), (46,120,256),
                              (62,493,128), (78,959,256), (96,210,306), (112,900,442)] {
            let phase = CGFloat(frame - start) / 18
            if phase > 0 && phase < 1 {
                sparkle(CGFloat(x), CGFloat(y), 44 * sin(.pi * phase))
            }
        }
        NSGraphicsContext.current = nil
        try bitmap.representation(using: .png, properties: [:])!
            .write(to: output.appendingPathComponent(String(format: "%03d.png", frame)))
    }
}
