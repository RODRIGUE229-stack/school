# ================================================
# IUPM Platform - Test API PowerShell (Windows)
# ================================================

# Configuration
$API = "http://localhost:8000/backend/api.php"
$CookiesFile = "cookies.txt"

function Test-API {
    param(
        [string]$action,
        [string]$method = "GET",
        [object]$body = $null,
        [switch]$authenticated
    )
    
    $url = "$API`?action=$action"
    $headers = @{
        "Content-Type" = "application/json"
    }
    
    $params = @{
        Uri     = $url
        Method  = $method
        Headers = $headers
    }
    
    if ($body) {
        $params['Body'] = $body | ConvertTo-Json
    }
    
    if ($authenticated) {
        $params['WebSession'] = $session
    }
    
    try {
        $response = Invoke-RestMethod @params
        return $response
    } catch {
        Write-Host "❌ Erreur: $_" -ForegroundColor Red
        return $null
    }
}

Write-Host "🧪 IUPM Platform - Test API PowerShell" -ForegroundColor Cyan
Write-Host "======================================" -ForegroundColor Cyan
Write-Host ""

# ================================================
# 1. LOGIN
# ================================================

Write-Host "1️⃣  Connexion admin..." -ForegroundColor Yellow

$session = New-Object Microsoft.PowerShell.Commands.WebRequestSession

$loginData = @{
    username = "admin"
    password = "admin123"
} | ConvertTo-Json

$loginResponse = Test-API -action "login" -method "POST" -body $loginData

if ($loginResponse.success) {
    Write-Host "✅ Connexion réussie" -ForegroundColor Green
    Write-Host "Admin: $($loginResponse.admin.username)" -ForegroundColor Green
} else {
    Write-Host "❌ Erreur de connexion: $($loginResponse.message)" -ForegroundColor Red
}

Write-Host ""

# ================================================
# 2. VÉRIFIER AUTHENTIFICATION
# ================================================

Write-Host "2️⃣  Vérifier l'authentification..." -ForegroundColor Yellow

$authResponse = Test-API -action "check_auth" -authenticated

if ($authResponse.authenticated) {
    Write-Host "✅ Authentifié en tant que: $($authResponse.admin.username)" -ForegroundColor Green
} else {
    Write-Host "❌ Non authentifié" -ForegroundColor Red
}

Write-Host ""

# ================================================
# 3. GET LICENCES
# ================================================

Write-Host "3️⃣  Récupérer les licences..." -ForegroundColor Yellow

$licencesResponse = Test-API -action "get_licences"

if ($licencesResponse.licences.Count -gt 0) {
    Write-Host "✅ $($licencesResponse.licences.Count) licence(s) trouvée(s)" -ForegroundColor Green
    $licencesResponse.licences | ForEach-Object {
        Write-Host "   - $($_.nom)" -ForegroundColor Cyan
    }
} else {
    Write-Host "❌ Aucune licence trouvée" -ForegroundColor Red
}

Write-Host ""

# ================================================
# 4. GET SEMESTRES
# ================================================

Write-Host "4️⃣  Récupérer les semestres..." -ForegroundColor Yellow

$semestresResponse = Test-API -action "get_semestres"

if ($semestresResponse.semestres.Count -gt 0) {
    Write-Host "✅ $($semestresResponse.semestres.Count) semestre(s) trouvé(s)" -ForegroundColor Green
    $semestresResponse.semestres | ForEach-Object {
        Write-Host "   - $($_.nom)" -ForegroundColor Cyan
    }
} else {
    Write-Host "❌ Aucun semestre trouvé" -ForegroundColor Red
}

Write-Host ""

# ================================================
# 5. GET ANNEES
# ================================================

Write-Host "5️⃣  Récupérer les années..." -ForegroundColor Yellow

$anneesResponse = Test-API -action "get_annees"

if ($anneesResponse.annees.Count -gt 0) {
    Write-Host "✅ $($anneesResponse.annees.Count) année(s) trouvée(s)" -ForegroundColor Green
    $anneesResponse.annees | ForEach-Object {
        Write-Host "   - $($_.annee): $($_.description)" -ForegroundColor Cyan
    }
} else {
    Write-Host "❌ Aucune année trouvée" -ForegroundColor Red
}

Write-Host ""

# ================================================
# 6. GET TYPES ÉPREUVES
# ================================================

Write-Host "6️⃣  Récupérer les types d'épreuves..." -ForegroundColor Yellow

$typesResponse = Test-API -action "get_types_epreuves"

if ($typesResponse.types.Count -gt 0) {
    Write-Host "✅ $($typesResponse.types.Count) type(s) d'épreuves trouvé(s)" -ForegroundColor Green
    $typesResponse.types | ForEach-Object {
        Write-Host "   - $($_.nom)" -ForegroundColor Cyan
    }
} else {
    Write-Host "❌ Aucun type trouvé" -ForegroundColor Red
}

Write-Host ""

# ================================================
# 7. GET TOUTES LES ÉPREUVES
# ================================================

Write-Host "7️⃣  Récupérer toutes les épreuves..." -ForegroundColor Yellow

$epreuvesResponse = Test-API -action "get_epreuves"

if ($epreuvesResponse.epreuves.Count -gt 0) {
    Write-Host "✅ $($epreuvesResponse.epreuves.Count) épreuve(s) trouvée(s)" -ForegroundColor Green
    $epreuvesResponse.epreuves | Select-Object -First 3 | ForEach-Object {
        Write-Host "   - $($_.titre) ($($_.matiere))" -ForegroundColor Cyan
    }
} else {
    Write-Host "⚠️  Aucune épreuve trouvée (normal si nouvelle installation)" -ForegroundColor Yellow
}

Write-Host ""

# ================================================
# 8. GET STATISTIQUES
# ================================================

Write-Host "8️⃣  Récupérer les statistiques..." -ForegroundColor Yellow

$statsResponse = Test-API -action "get_statistiques" -authenticated

if ($statsResponse.stats) {
    Write-Host "✅ Statistiques obtenues:" -ForegroundColor Green
    Write-Host "   Total épreuves: $($statsResponse.stats.total_epreuves)" -ForegroundColor Cyan
    Write-Host "   Total vues: $($statsResponse.stats.total_vues)" -ForegroundColor Cyan
    Write-Host "   Total téléchargés: $($statsResponse.stats.total_telecharges)" -ForegroundColor Cyan
} else {
    Write-Host "❌ Erreur lors de la récupération des statistiques" -ForegroundColor Red
}

Write-Host ""

# ================================================
# 9. LOGOUT
# ================================================

Write-Host "9️⃣  Déconnexion..." -ForegroundColor Yellow

$logoutResponse = Test-API -action "logout" -authenticated

if ($logoutResponse.success) {
    Write-Host "✅ Déconnexion réussie" -ForegroundColor Green
} else {
    Write-Host "❌ Erreur lors de la déconnexion" -ForegroundColor Red
}

Write-Host ""
Write-Host "✅ Tests terminés!" -ForegroundColor Green
Write-Host ""
Write-Host "📝 Notes:" -ForegroundColor Yellow
Write-Host "- Assurez-vous que le serveur PHP est en cours d'exécution"
Write-Host "- Les requêtes utilisent la session pour l'authentification"
Write-Host "- Pour d'autres tests, consultez la documentation API.md"
