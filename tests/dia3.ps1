param([string]$Xampp = 'C:\xampp', [switch]$Demostracion, [string]$Navegador)
$ErrorActionPreference = 'Stop'
$repo = (Resolve-Path (Join-Path $PSScriptRoot '..')).Path
$base = Join-Path ([IO.Path]::GetTempPath()) ('preverix-qa-' + [Guid]::NewGuid().ToString('N'))
$data = Join-Path $base 'data'
$mysql = Join-Path $Xampp 'mysql\bin'
$php = Join-Path $Xampp 'php\php.exe'
function PuertoLibre {
    $socket = [Net.Sockets.TcpListener]::new([Net.IPAddress]::Loopback,0)
    $socket.Start()
    try { $socket.LocalEndpoint.Port } finally { $socket.Stop() }
}
$dbPort=PuertoLibre
$httpPort=PuertoLibre
while ($httpPort -eq $dbPort) { $httpPort=PuertoLibre }
$env:PREVERIX_QA_DIR=$base
$env:PREVERIX_QA_PORT="$dbPort"
$env:PREVERIX_QA_HTTP="$httpPort"
$env:PREVERIX_QA_SECRET=[Guid]::NewGuid().ToString('N')
$env:PREVERIX_QA_APP=[Guid]::NewGuid().ToString('N')
try {
    New-Item -ItemType Directory -Path $base | Out-Null
    & (Join-Path $mysql 'mysql_install_db.exe') "--datadir=$data" "--port=$dbPort" "--password=$env:PREVERIX_QA_SECRET" --silent
    if ($LASTEXITCODE -ne 0) { throw 'No se pudo inicializar la instancia aislada.' }
    $db=Start-Process (Join-Path $mysql 'mysqld.exe') -ArgumentList @('--no-defaults', ('--datadir="'+$data+'"'),('--basedir="'+(Join-Path $Xampp 'mysql')+'"'),"--port=$dbPort",'--bind-address=127.0.0.1','--max-connections=24','--innodb-buffer-pool-size=32M') -WindowStyle Hidden -PassThru -RedirectStandardOutput (Join-Path $base 'mysql-out.log') -RedirectStandardError (Join-Path $base 'mysql-err.log')
    $web=Join-Path $base 'web'
    New-Item -ItemType Directory -Path "$web\app" -Force | Out-Null
    Get-ChildItem (Join-Path $repo 'app') -Exclude 'config.php' | Copy-Item -Destination "$web\app" -Recurse
    Copy-Item -LiteralPath (Join-Path $repo 'public') -Destination $web -Recurse
    & $php (Join-Path $PSScriptRoot 'dia3.php') preparar
    if ($LASTEXITCODE -ne 0) { throw 'La instalación aislada falló.' }
    $http=Start-Process $php -ArgumentList @('-d','display_errors=0','-d',('session.save_path="'+$base+'"'),'-S',"127.0.0.1:$httpPort",'-t',('"'+$web+'\public"')) -WindowStyle Hidden -PassThru -RedirectStandardError (Join-Path $base 'php.log')
    if ($Demostracion) {
        & $php (Join-Path $PSScriptRoot 'dia3.php') demostracion
        if ($LASTEXITCODE -ne 0) { throw 'No se pudo preparar la demostración temporal.' }
        $pma=Join-Path $base 'phpMyAdmin'
        New-Item -ItemType Directory -Path $pma | Out-Null
        Get-ChildItem (Join-Path $Xampp 'phpMyAdmin') -Exclude 'config.inc.php' | Copy-Item -Destination $pma -Recurse
        Copy-Item -LiteralPath (Join-Path $base 'pma-config.php') -Destination (Join-Path $pma 'config.inc.php')
        $adminPort=PuertoLibre
        $adminWeb=Start-Process $php -ArgumentList @('-d',('session.save_path="'+$base+'"'),'-S',"127.0.0.1:$adminPort",'-t',('"'+$pma+'"')) -WindowStyle Hidden -PassThru
        Write-Output "Video P1-P4 http://127.0.0.1:$httpPort/ · SQL V1 http://127.0.0.1:$adminPort/ · base preverix_qa_vacia"
        Read-Host 'Pulsa Intro al terminar la grabacion para cerrar el ensayo' | Out-Null
        return
    }
    & $php (Join-Path $PSScriptRoot 'dia3.php') verificar
    if ($LASTEXITCODE -ne 0) { throw 'Falló la validación aislada.' }
    & $php (Join-Path $PSScriptRoot 'dia3.php') dia4
    if ($LASTEXITCODE -ne 0) { throw 'Falló el verificador en la instancia aislada.' }
    & $php (Join-Path $PSScriptRoot 'dia3.php') dia5
    if ($LASTEXITCODE -ne 0) { throw 'Falló la validación del Día 5 en la instancia aislada.' }
    Get-ChildItem (Join-Path $repo 'app'),(Join-Path $repo 'public'),$PSScriptRoot -Recurse -Filter '*.php' | ForEach-Object {
        & $php -l $_.FullName | Out-Null
        if ($LASTEXITCODE -ne 0) { throw "Sintaxis incorrecta en $($_.Name)" }
    }
    Write-Output 'OK sintaxis PHP completa'
    if ($Navegador) {
        $pdf=Join-Path $base 'reporte-simulado.pdf'
        $printProfile=Join-Path $base 'perfil-impresion'
        $impresion=Start-Process $Navegador -WindowStyle Hidden -PassThru -ArgumentList @('--headless','--disable-gpu','--no-first-run','--no-pdf-header-footer',('--user-data-dir="'+$printProfile+'"'),('--print-to-pdf="'+$pdf+'"'),"http://127.0.0.1:$httpPort/reporte-r01.php")
        if (!$impresion.WaitForExit(45000)) { $impresion.Kill(); throw 'Tiempo agotado al imprimir el reporte QA.' }
        $contenidoPDF=[Text.Encoding]::ASCII.GetString([IO.File]::ReadAllBytes($pdf))
        if ([regex]::Matches($contenidoPDF,'/Type\s*/Page\b').Count -ne 1) { throw 'El reporte QA debe ocupar una página A4.' }
        Write-Output 'OK PDF simulado de una pagina en QA'
        Copy-Item -LiteralPath (Join-Path $PSScriptRoot 'mapa.html') -Destination "$web\public\qa-mapa.html"
        $perfil=Join-Path $base 'perfil'
        $dom=Join-Path $base 'mapa.html'
        $chrome=Start-Process $Navegador -ArgumentList @('--headless','--disable-gpu','--disable-software-rasterizer','--disable-background-networking','--no-sandbox','--disable-dev-shm-usage','--disable-features=VizDisplayCompositor','--allow-file-access-from-files','--no-first-run',('--user-data-dir="'+$perfil+'"'),'--dump-dom','--virtual-time-budget=15000',"http://127.0.0.1:$httpPort/qa-mapa.html") -WindowStyle Hidden -PassThru -RedirectStandardOutput $dom
        if (!$chrome.WaitForExit(50000)) { $chrome.Kill(); throw 'Tiempo agotado en el navegador.' }
        if (!(Select-String -LiteralPath $dom -Pattern 'data-resultado="correcto"' -Quiet)) { throw 'El panel del mapa no supero la prueba en navegador.' }
        Write-Output 'OK seleccion de nodo, carga de evidencia y enlace en navegador'
    }
} finally {
    if ($adminWeb -and !$adminWeb.HasExited) { $adminWeb.Kill(); $adminWeb.WaitForExit() }
    if ($http -and !$http.HasExited) { $http.Kill(); $http.WaitForExit() }
    if ($db -and !$db.HasExited) { $db.Kill(); $db.WaitForExit() }
    if (Test-Path -LiteralPath $base) {
        $resolved=(Resolve-Path -LiteralPath $base).Path
        if ((Split-Path $resolved -Parent) -eq ([IO.Path]::GetTempPath().TrimEnd('\')) -and (Split-Path $resolved -Leaf) -match '^preverix-qa-[a-f0-9]{32}$') {
            Remove-Item -LiteralPath $resolved -Recurse -Force
        }
    }
    'DIR','PORT','HTTP','SECRET','APP' | ForEach-Object { Remove-Item -LiteralPath "Env:PREVERIX_QA_$_" -ErrorAction SilentlyContinue }
}

