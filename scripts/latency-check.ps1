$Endpoint = "http://127.0.0.1:8083/health/ready"
$Iterations = 20
$IntervalSeconds = 5
$LatencyThresholdMs = 500

$successCount = 0
$latencyPassCount = 0
$failureCount = 0
$latencies = @()

Write-Host "SLI/SLO Latency Measurement"
Write-Host "Endpoint: $Endpoint"
Write-Host "Latency target: <= $LatencyThresholdMs ms"
Write-Host "Checks: $Iterations"
Write-Host "----------------------------------------"

for ($i = 1; $i -le $Iterations; $i++) {
    $timestamp = Get-Date -Format "yyyy-MM-dd HH:mm:ss"
    $stopwatch = [System.Diagnostics.Stopwatch]::StartNew()

    try {
        $response = Invoke-RestMethod -Uri $Endpoint -Method Get -TimeoutSec 5
        $stopwatch.Stop()
        $elapsed = [math]::Round($stopwatch.Elapsed.TotalMilliseconds, 2)

        if ($response.status -eq "ready" -and $response.database -eq "connected") {
            $successCount++
            $latencies += $elapsed

            if ($elapsed -le $LatencyThresholdMs) {
                $latencyPassCount++
                $result = "PASS"
            }
            else {
                $result = "FAIL - Above 500 ms"
            }

            Write-Host "[$timestamp] Check $i/$Iterations : $result - $elapsed ms"
        }
        else {
            $failureCount++
            Write-Host "[$timestamp] Check $i/$Iterations : FAIL - Not ready"
        }
    }
    catch {
        $stopwatch.Stop()
        $failureCount++
        Write-Host "[$timestamp] Check $i/$Iterations : FAIL - Request error"
    }

    if ($i -lt $Iterations) {
        Start-Sleep -Seconds $IntervalSeconds
    }
}

$availability = [math]::Round(($successCount / $Iterations) * 100, 2)

if ($latencies.Count -gt 0) {
    $averageLatency = [math]::Round(($latencies | Measure-Object -Average).Average, 2)
    $sorted = @($latencies | Sort-Object)
    $p95Index = [math]::Ceiling(0.95 * $sorted.Count) - 1
    $p95Latency = $sorted[$p95Index]
    $latencyPercentage = [math]::Round(($latencyPassCount / $successCount) * 100, 2)
}
else {
    $averageLatency = 0
    $p95Latency = 0
    $latencyPercentage = 0
}

Write-Host "----------------------------------------"
Write-Host "Total checks: $Iterations"
Write-Host "Successful checks: $successCount"
Write-Host "Failed checks: $failureCount"
Write-Host "Availability SLI: $availability%"
Write-Host "Average latency: $averageLatency ms"
Write-Host "95th percentile latency: $p95Latency ms"
Write-Host "Checks within 500 ms: $latencyPassCount / $successCount"
Write-Host "Latency SLI: $latencyPercentage%"
Write-Host "Availability SLO (>=95%): $(if ($availability -ge 95) {'PASS'} else {'FAIL'})"
Write-Host "Latency SLO (>=95% within 500 ms): $(if ($latencyPercentage -ge 95) {'PASS'} else {'FAIL'})"
