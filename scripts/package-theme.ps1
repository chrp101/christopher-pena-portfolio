# =============================================================================
# Package Christopher Pena WordPress Theme (.zip with POSIX forward-slash paths)
# =============================================================================
$ErrorActionPreference = "Stop"

$repoRoot  = Split-Path -Parent $PSScriptRoot
$themeSlug = "christopher-pena"
$themeDir  = Join-Path $repoRoot "wp-theme\$themeSlug"
$distDir   = Join-Path $repoRoot "dist"

# Parse canonical theme version directly from style.css
$styleCssContent = Get-Content (Join-Path $themeDir "style.css") -Raw
if ($styleCssContent -match '(?m)^Version:\s*([0-9]+\.[0-9]+\.[0-9]+)') {
    $themeVersion = $Matches[1]
} else {
    throw "Could not parse Version header from wp-theme/$themeSlug/style.css"
}

New-Item -ItemType Directory -Force -Path $distDir | Out-Null
Get-ChildItem -Path $distDir -Filter "christopher-pena-wp-theme*.zip" -ErrorAction SilentlyContinue | Remove-Item -Force
Get-ChildItem -Path $distDir -Filter "christopher-pena-resume-v*.pdf" -ErrorAction SilentlyContinue | Remove-Item -Force
Get-ChildItem -Path $distDir -Filter "christopher-pena-site-icon*.png" -ErrorAction SilentlyContinue | Remove-Item -Force

$zipPath = Join-Path $distDir "christopher-pena-wp-theme-v$themeVersion.zip"

# 1. Sync shared assets (CSS, JS, images/certs, and versioned PDFs) from root /assets into wp-theme
Write-Host "[1/3] Syncing shared assets & versioned PDFs into WordPress theme..."
New-Item -ItemType Directory -Force -Path (Join-Path $themeDir "assets\css") | Out-Null
New-Item -ItemType Directory -Force -Path (Join-Path $themeDir "assets\js") | Out-Null
New-Item -ItemType Directory -Force -Path (Join-Path $themeDir "assets\images\certs") | Out-Null
New-Item -ItemType Directory -Force -Path (Join-Path $themeDir "assets\docs") | Out-Null

Get-ChildItem -Path (Join-Path $themeDir "assets\docs") -Filter "*.pdf" -ErrorAction SilentlyContinue | Remove-Item -Force

Copy-Item (Join-Path $repoRoot "assets\css\*")    (Join-Path $themeDir "assets\css")    -Force
Copy-Item (Join-Path $repoRoot "assets\js\*")     (Join-Path $themeDir "assets\js")     -Force
Copy-Item (Join-Path $repoRoot "assets\images\*") (Join-Path $themeDir "assets\images") -Recurse -Force
Copy-Item (Join-Path $repoRoot "assets\docs\*-v$themeVersion.pdf") (Join-Path $themeDir "assets\docs") -Force

$resumeSrc = Join-Path $repoRoot "assets\docs\christopher-pena-resume-v$themeVersion.pdf"
if (Test-Path $resumeSrc) {
    Copy-Item $resumeSrc (Join-Path $distDir "christopher-pena-resume-v$themeVersion.pdf") -Force
}

$iconMonoSrc = Join-Path $repoRoot "assets\images\site-icon-512.png"
if (Test-Path $iconMonoSrc) {
    Copy-Item $iconMonoSrc (Join-Path $distDir "christopher-pena-site-icon-v$themeVersion.png") -Force
}

$iconHoloSrc = Join-Path $repoRoot "assets\images\site-icon-hologram-512.png"
if (Test-Path $iconHoloSrc) {
    Copy-Item $iconHoloSrc (Join-Path $distDir "christopher-pena-site-icon-hologram-v$themeVersion.png") -Force
}

# 2. Generate 1200x900 WordPress Theme Screenshot (screenshot.png)
Write-Host "[2/3] Generating 1200x900 WordPress theme screenshot.png..."
Add-Type -AssemblyName System.Drawing

$bmp = New-Object System.Drawing.Bitmap(1200, 900)
$g   = [System.Drawing.Graphics]::FromImage($bmp)
$g.SmoothingMode     = [System.Drawing.Drawing2D.SmoothingMode]::AntiAlias
$g.TextRenderingHint = [System.Drawing.Text.TextRenderingHint]::ClearTypeGridFit

# Background gradient (#050811 -> #0d162c)
$rect = New-Object System.Drawing.Rectangle(0, 0, 1200, 900)
$bgBrush = New-Object System.Drawing.Drawing2D.LinearGradientBrush(
    $rect,
    [System.Drawing.Color]::FromArgb(255, 5, 8, 17),
    [System.Drawing.Color]::FromArgb(255, 13, 22, 44),
    35.0
)
$g.FillRectangle($bgBrush, $rect)

# Subtle cyber grid lines
$gridPen = New-Object System.Drawing.Pen([System.Drawing.Color]::FromArgb(22, 56, 189, 248), 1)
for ($x = 0; $x -lt 1200; $x += 60) { $g.DrawLine($gridPen, $x, 0, $x, 900) }
for ($y = 0; $y -lt 900; $y += 60)  { $g.DrawLine($gridPen, 0, $y, 1200, $y) }

# Top laser bar
$laserRect  = New-Object System.Drawing.Rectangle(0, 0, 1200, 8)
$laserBrush = New-Object System.Drawing.Drawing2D.LinearGradientBrush(
    $laserRect,
    [System.Drawing.Color]::FromArgb(255, 0, 240, 255),
    [System.Drawing.Color]::FromArgb(255, 99, 102, 241),
    0.0
)
$g.FillRectangle($laserBrush, $laserRect)

# Typography on left column
$cyanBrush  = New-Object System.Drawing.SolidBrush([System.Drawing.Color]::FromArgb(255, 0, 240, 255))
$whiteBrush = New-Object System.Drawing.SolidBrush([System.Drawing.Color]::FromArgb(255, 241, 245, 249))
$mutedBrush = New-Object System.Drawing.SolidBrush([System.Drawing.Color]::FromArgb(255, 148, 163, 184))
$greenBrush = New-Object System.Drawing.SolidBrush([System.Drawing.Color]::FromArgb(255, 16, 185, 129))

$fontMono  = New-Object System.Drawing.Font("Consolas", 15, [System.Drawing.FontStyle]::Bold)
$fontTitle = New-Object System.Drawing.Font("Segoe UI", 44, [System.Drawing.FontStyle]::Bold)
$fontSub   = New-Object System.Drawing.Font("Segoe UI", 20, [System.Drawing.FontStyle]::Regular)
$fontSmall = New-Object System.Drawing.Font("Consolas", 13, [System.Drawing.FontStyle]::Regular)

$g.DrawString("● WP THEME v$themeVersion // 3D HOLOGRAM & QA PORTFOLIO", $fontMono, $greenBrush, 64, 150)
$g.DrawString("Christopher", $fontTitle, $whiteBrush, 58, 210)
$g.DrawString("Peña", $fontTitle, $cyanBrush, 58, 278)
$g.DrawString("Senior QA Engineer • Automation", $fontSub, $mutedBrush, 64, 375)
$g.DrawString("Healthcare IT & Custom WordPress", $fontSub, $mutedBrush, 64, 412)
$g.DrawString("▸ Python • Selenium • Pytest • SQL", $fontSmall, $cyanBrush, 64, 490)
$g.DrawString("▸ 3D Scroll Portfolio Stage", $fontSmall, $cyanBrush, 64, 524)
$g.DrawString("▸ CompTIA CIOS • Network+ • A+", $fontSmall, $cyanBrush, 64, 558)
$g.DrawString("▸ Live WP Customizer Controls", $fontSmall, $cyanBrush, 64, 592)

# Composite portfolio screenshot card on right
$previewImgPath = Join-Path $themeDir "assets\images\qol-hospice-preview.png"
if (Test-Path $previewImgPath) {
    $framePen   = New-Object System.Drawing.Pen([System.Drawing.Color]::FromArgb(160, 0, 240, 255), 3)
    $chromeFill = New-Object System.Drawing.SolidBrush([System.Drawing.Color]::FromArgb(240, 15, 23, 42))
    $g.FillRectangle($chromeFill, 540, 190, 600, 415)

    $previewImg = [System.Drawing.Image]::FromFile($previewImgPath)
    $g.DrawImage($previewImg, 544, 226, 592, 375)
    $previewImg.Dispose()

    $g.DrawRectangle($framePen, 540, 190, 600, 415)
    $g.DrawString("https://qualityoflifehospicenv.com/", $fontSmall, $cyanBrush, 560, 199)
}

$screenshotOut = Join-Path $themeDir "screenshot.png"
$bmp.Save($screenshotOut, [System.Drawing.Imaging.ImageFormat]::Png)
$g.Dispose()
$bmp.Dispose()

# 3. Build POSIX-compliant ZIP archive (forward-slash entry names for Linux/Windows WP servers)
Write-Host "[3/3] Creating installable WordPress theme archive: $zipPath"
New-Item -ItemType Directory -Force -Path $distDir | Out-Null
if (Test-Path $zipPath) { Remove-Item $zipPath -Force }

Add-Type -AssemblyName System.IO.Compression
Add-Type -AssemblyName System.IO.Compression.FileSystem

$zipStream = [System.IO.File]::Open($zipPath, [System.IO.FileMode]::Create)
$archive   = New-Object System.IO.Compression.ZipArchive($zipStream, [System.IO.Compression.ZipArchiveMode]::Create, $false)

$files = Get-ChildItem -Path $themeDir -Recurse -File
foreach ($file in $files) {
    $relPath   = $file.FullName.Substring($themeDir.Length + 1).Replace('\', '/')
    $entryName = "$themeSlug/$relPath"
    [System.IO.Compression.ZipFileExtensions]::CreateEntryFromFile(
        $archive,
        $file.FullName,
        $entryName,
        [System.IO.Compression.CompressionLevel]::Optimal
    ) | Out-Null
}

$archive.Dispose()
$zipStream.Dispose()

$zipInfo = Get-Item $zipPath
Write-Host ("SUCCESS: Built {0} ({1:N1} KB)" -f $zipInfo.FullName, ($zipInfo.Length / 1KB))
