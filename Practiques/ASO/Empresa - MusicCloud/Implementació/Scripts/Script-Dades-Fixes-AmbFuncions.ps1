# ================================================================================
# Script per crear, on tant el nom de la OU com la ruta son fixes amb funcions.
# ================================================================================
function NovaOu {
	[CmdletBinding()]
	param (
		[Parameter(Mandatory = $true)]
		[string]$NomOU,
		
		
	)