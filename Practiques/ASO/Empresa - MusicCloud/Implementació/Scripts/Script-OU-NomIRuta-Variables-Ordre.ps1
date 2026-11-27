# ====================================================================================
# Script per crear OU amb el nom de la OU i la ruta variables però no afecta l'ordre
# ====================================================================================

Import-Module ActiveDirectory

$RutaBase = "OU=MusicCloud,DC=musiccloud,DC=local"
$LlistaOU = "DeptProva1", "DeptProva2"

foreach ($NomOU in $LlistaOU) {
    $RutaOU = "OU=$NomOU,$RutaBase"
    $Existeix = Get-ADObject -Filter "DistinguishedName -eq '$RutaOU'"
    if (-not $Existeix) {
        New-ADOrganizationalUnit -Name $NomOU -Path $RutaBase -ProtectedFromAccidentalDeletion $false
        Write-Host "[+] S'ha creat la OU '$NomOU' a '$RutaOU' correctament."
    } else {
        Write-Host "[!] L'OU '$NomOU' ja existeix i s'omet."
    }
}
