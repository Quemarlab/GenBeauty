# Renders every ./svg/*.svg to ./png/*.png using headless Edge (no extra tools needed).
$edge = "C:\Program Files (x86)\Microsoft\Edge\Application\msedge.exe"
$here = Split-Path -Parent $MyInvocation.MyCommand.Path
New-Item -ItemType Directory -Force "$here\png" | Out-Null
Get-ChildItem "$here\svg\*.svg" | ForEach-Object {
    $svg = Get-Content $_.FullName -Raw
    $m = [regex]::Match($svg, 'width="(\d+)" height="(\d+)"')
    $w = [int]$m.Groups[1].Value; $h = [int]$m.Groups[2].Value
    $out = "$here\png\$($_.BaseName).png"
    & $edge --headless=new --disable-gpu --hide-scrollbars --force-device-scale-factor=1 --window-size="$w,$h" --screenshot="$out" ("file:///" + $_.FullName.Replace('\','/')) 2>$null | Out-Null
    "{0,-28} {1}x{2}  {3:N0} KB" -f $_.BaseName, $w, $h, ((Get-Item $out).Length / 1KB)
}
