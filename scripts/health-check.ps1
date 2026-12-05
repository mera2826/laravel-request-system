param(
    [string]$Endpoint = "http://127.0.0.1:8083/health/ready",
    [int]$Iterations = 20,
    [int]$IntervalSeconds = 5
)

Write-Host "Readiness Health Check"
Write-Host "Endpoint: $Endpoint"
Write-Host "Iterations: $Iterations"
Write-Host "Interval: $IntervalSeconds seconds"
Write-Host "----------------------------------------"

$successCount = 0
$failureCount = 0

for ($i = 1; $i -le $Iterations; $i++) {
    $timestamp = Get-Date -Format "yyyy-MM-dd HH:mm:ss"

    try {
        $response = Invoke-RestMethod -Uri $Endpoint -Method Get -TimeoutSec 10

        if ($response.status -eq "ready" -and $response.database -eq "connected") {
            $successCount++
            Write-Host "[$timestamp] Check $i/$Iterations : PASS - Application ready; database connected"
        }
        else {
            $failureCount++
            Write-Host "[$timestamp] Check $i/$Iterations : FAIL - Unexpected readiness response"
        }
    }
    catch {
        $failureCount++
        Write-Host "[$timestamp] Check $i/$Iterations : FAIL - $($_.Exception.Message)"
    }

    if ($i -lt $Iterations) {
        Start-Sleep -Seconds $IntervalSeconds
    }
}

Write-Host "----------------------------------------"
Write-Host "Total checks: $Iterations"
Write-Host "Successful checks: $successCount"
Write-Host "Failed checks: $failureCount"

if ($failureCount -eq 0) {
    Write-Host "RESULT: PASS"
}
else {
    Write-Host "RESULT: REVIEW REQUIRED"
}
