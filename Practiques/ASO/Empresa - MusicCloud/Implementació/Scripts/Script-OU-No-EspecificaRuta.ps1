# ===================================================================================================
# Escript on el nom de la OU és obligatori, si la ruta no s'especifica, hi ha una ruta per defecte
# ===================================================================================================

# Nom i ruta ou
$LlistaOU = ""
$RutaPersonalitzada = ""

if (-not $LlistaOU) {
    Write-Host "[-] Error: El nom de la OU és obligatori"
} else {
    foreach ($NomOU in $LlistaOU) {
        if ( -not $RutaPersonalitzada) {
            $RutaBase = "OU=MusicCloud,DC=musiccloud,DC=local"
            $RutaCompleta = "OU=$NomOU,$RutaBase"
            $Existeix = Get-ADObject -Filter "DistinguishedName -eq '$RutaCompleta'"
            if (-not $Existeix) {
                New-ADOrganizationalUnit -Name $NomOU -Path $RutaBase -ProtectedFromAccidentalDeletion $false
                Write-Host "[+] No s'ha especificat cap ruta personalitzada , per tant s'utilitza la ruta per defecte '$RutaBase', s'ha creat la OU '$RutaCompleta'"
            }
            else {

                Write-Host "[!] Ja existeix la OU '$RutaCompleta' s'omet."
            }
        } else {
            $RutaTotal = "OU=$NomOU,$RutaPersonalitzada"
            $Existeix = Get-ADObject -Filter "DistinguishedName -eq '$RutaTotal'"
            if (-not $Existeix) {
                New-ADOrganizationalUnit -Name $NomOU -Path $RutaPersonalitzada -ProtectedFromAccidentalDeletion $false
                Write-Host "[+] S' ha creat la OU '$NomOU' a '$RutaPersonalitzada'."
            } else {
                Write-Host "[!] Ja existeix la OU '$RutaCompleta' s'omet."
            }
        }
    }
}