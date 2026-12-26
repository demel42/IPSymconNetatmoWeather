# Versions-Historie

- 2.1.4 @ 26.12.2026 14:45
  - Neu: Hinweis im Formular, wenn der WebHook nicht registriert oder einer anderen Instanz zugeordnet ist
  - Änderung: Konfigurator: Schaltflächen _Modul-Informationen_ und _Ressourcenverbrauch_ im neuen Panel „Protokollierung und Debug“ statt im Experten-Bereich; Liste 5 bis 20 Zeilen hoch
  - Änderung: Station: Liste der Module 5 bis 20 Zeilen hoch
  - Fix: Übersetzungen (Windchill doppelt, Spalte „Typ“, Meldung zum Verbindungstyp)
  - interne Änderungen
    - `curl_close()` entfernt (ohne Wirkung seit PHP 8.0)
    - Übersetzungsdateien: eindeutige Gliederungs-Marker (gültiges JSON)
  - update submodule CommonStubs
    - Zuordnung des WebHooks prüfbar, Listen im Formular (Referenzen, Ressourcenverbrauch) 5 bis 20 Zeilen hoch

- 2.1.3 @ 23.12.2026 14:46
  - Fix: Größe der Daten im Netatmo-Webhook begrenzt

- 2.1.2 @ 22.12.2026 11:32
  - Fix: Device – WebHook liefert nur noch die Symbole (_imgs/_) als Dateien aus
  - Fix: Device – Debug-Ausgabe des WebHook maskiert Zugangsdaten
  - Änderung: IO – eine Webhook-Meldung mit falscher Signatur wird nur noch im Debug vermerkt, nicht mehr im Log
  - Änderung: IO – Debug-Ausgabe der Webhook-Meldungen maskiert Zugangsdaten

- 2.1.1 @ 22.12.2026 11:15
  - Fix: IO – ein Aufruf der OAuth-Rückmeldung ohne oder mit ungültigem Code verwirft eine bestehende Anmeldung nicht mehr
  - interne Änderungen: Altcode der früheren Anmeldung per Benutzername/Passwort entfernt

- 2.1 @ 21.12.2026 10:55
  - Änderung: Konfigurationsformular
    - Client-Secret (und ggf. Passwort) verdeckt, mit Schaltfläche _einblenden_/_ausblenden_ lesbar
    - Felder für Zugangsdaten einheitlich breit
    - ohne Symcon Connect wird statt des Refresh-Tokens nur noch angezeigt, ob einer vorhanden ist
    - „Modul-Informationen“ und „Ressourcenverbrauch“ jetzt im Panel „Protokollierung und Debug“
  - Änderung: „IP-Symcon Connect“ heißt jetzt „Symcon Connect“
  - update submodule CommonStubs
    - Formular: verdecktes Feld mit _einblenden_/_ausblenden_
    - Formular: Modul-Informationen und Ressourcenverbrauch im Panel „Protokollierung und Debug“
    - Formular: Beschriftung „Geheimnisse wieder ausblenden“

- 2.0.1 @ 20.12.2026 13:16
  - interne Änderungen
    - Datenfluss zwischen I/O und Geräten HEX-kodiert
  - update submodule CommonStubs
    - Hilfsfunktionen für den Datenfluss (HEX-Kodierung bei `IPSModuleStrict`)
    - Fix: Datenfluss mit sehr großen Datenpaketen; Abbruch beim Empfang ungültiger Daten

- 2.0 @ 19.12.2026 13:41
  - Änderung: Umstellung auf die Basisklasse `IPSModuleStrict`
    - die Statusvariablen sind schreibgeschützt, `SetValue()` aus eigenen Skripten ist nicht mehr möglich
    - WebHook und OAuth werden direkt bei Symcon registriert; die bisherigen Einträge in der WebHook- bzw. OAuth-Control werden automatisch entfernt
    - die übergeordnete Instanz wird beim Anlegen über die Konsole vorgeschlagen
  - Änderung: Mindestversion Symcon 8.2
  - update submodule CommonStubs
    - Darstellungen: Vorgabe für bestehende Instanzen nur noch über `Migrate()`
    - Unterstützung von `IPSModuleStrict`

- 1.56 @ 18.12.2026 11:16
  - Änderung: Konfigurationsformular: Panel „Protokollierung und Debug“ (API-Aufrufe sammeln, Geheimnisse im Debug anzeigen), Modul-Informationen und Ressourcenverbrauch im Experten-Bereich, Version in der Kopfzeile
  - Änderung: Mindestversion Symcon 8.0
  - Änderung: bei Darstellungen werden auch beim Abschließen eines Modul-Updates keine Variablenprofile angelegt
  - Fix: Texte von WLAN-/Funksignal und Batterie fehlten bei Darstellungen (ohne Variablenprofil)
  - update submodule CommonStubs
    - Formular: Panel „Protokollierung und Debug“, Modul-Informationen als Dialog und auch im Debug
    - Darstellungen: negative Werte in roter Schrift, Wertanzeige mit Abstufung der Einheit, Dauer, Datenrate
    - AdjustAction() stellt die Darstellung passend zur Aktion um
    - bestehende Instanzen behalten beim Update die Variablenprofile (über `Migrate()`)

- 1.55.2 @ 15.12.2026 14:34
  - Änderung: bei gewählten Darstellungen werden keine Variablenprofile mehr angelegt (auch nicht von IO/Konfigurator); vorhandene Profile bleiben erhalten
  - Neu: bei Darstellungen im Experten-Bereich „Nicht mehr benutzte Variablenprofile löschen“ (mit Rückfrage) statt „Variablenprofile erneut einrichten“
  - update submodule CommonStubs
    - Schaltfläche „Variablenprofile erneut einrichten“ bzw. „nicht mehr benutzte löschen“ (`DeleteVarProfiles()`)
    - fehlendes Profil beim Rückfall auf Variablenprofile nachlegen

- 1.55.1 @ 15.12.2026 13:08
  - Neu (NetatmoWeatherDevice): bei gewählten Darstellungen erhalten auch die Variablen mit Standardprofilen eine Darstellung (Zeitpunkte, Status, Statusübersicht)
  - update submodule CommonStubs
    - Zuordnung der Standardprofile zu Darstellungen (`StandardProfile2Presentation()`)
    - `ApiCallCollect()`: wechselnde Zahlen im Fehlertext von curl vereinheitlicht

- 1.55 @ 14.12.2026 15:58
  - Neu (NetatmoWeatherDevice): Darstellungen statt Variablenprofilen (ab Symcon 9.0), wählbar per Instanz-Eigenschaft; Voreinstellung bei neuen Instanzen Darstellungen, bestehende Instanzen behalten die Variablenprofile; betrifft alle Variablen mit eigenen Variablenprofilen
  - update submodule CommonStubs
    - Darstellungen statt Variablenprofilen: `CommonMaintainVariable()`, `VarProfile2Presentation()`, `IsNewInstance()` u. a.

- 1.54.2 @ 07.12.2026 13:14
  - Fix: nach einem Neustart konnte die Anmeldung bei Netatmo parallel erneuert werden (Datenabruf und Webhook-Registrierung gleichzeitig); dadurch wurde der zuerst geholte Access-Token ungültig und Abruf bzw. Webhook-Registrierung schlugen mit „http-code 403 (forbidden)“ fehl
  - interne Änderungen
    - Erneuerung des Access-Token per Semaphore abgesichert
    - Webhook wird nach dem Neustart nur noch über den ersten Datenabruf registriert, nicht mehr zusätzlich über eine parallele Aktion

- 1.54.1 @ 07.12.2026 12:49
  - Fix: Schreibfehler in der Dokumentation
  - interne Änderungen
    - Bezeichner mit falschem Zeichen korrigiert

- 1.54 @ 05.12.2026 18:45
  - Neu: Client-Secret, Token und Codes (I/O) sowie das Wunderground-Passwort (Station/Modul) werden im Debug maskiert; Schalter „Geheimnisse im Debug anzeigen“ unter „Information“
  - Fix: ist der Refresh-Token ungültig (abgelaufen bzw. widerrufen), wird die Instanz auf „nicht angemeldet“ gesetzt statt den Abruf endlos zu wiederholen; Meldung im Log
  - Fix: keine Warnung im Log mehr, wenn der Login-Callback doppelt kommt (Code bereits eingelöst)
  - Fix: Mindestversion im README auf 6.2 korrigiert (wie in library.json)
  - interne Änderungen
    - HTTP-Fehler enthalten die Fehlerangabe von Netatmo
  - update submodule CommonStubs
    - Neu: MaskSecrets() zum Ausblenden von Geheimnissen im Debug
    - Fix: UnregisterHook(); Tippfehler im Funktionsnamen UnregisterOAuth()

- 1.53.1 @ 02.12.2026 10:31
  - Neu: Modul-Aktivität (I/O): Webhook-Meldungen, Abrufe, Registrierung des Webhooks und Login werden mit dem Zeitpunkt der Messdaten protokolliert (Anzeige in der Instanz-Konfiguration unter „Modul-Aktivität“)
  - Fix: Webhook: Lautstärke wird aus dem mittleren Schallpegel (`noise_avg`) übernommen statt aus dem aktuellen Wert

- 1.53 @ 01.12.2026 14:23
  - Neu: Webhook (Netatmo-API `/webhooks/v1`): neue Messwerte werden von Netatmo gemeldet und direkt übernommen; die regelmäßige Abfrage erfolgt dann mit eigenem Intervall (Standard 60 min) und ergänzt nur noch fehlende Daten
  - Fix: Update-Timer läuft bei ungültiger Konfiguration nicht mehr bzw. startet nach Login/Setzen des Refresh-Token wieder
  - Fix: Abfrage-Timeout der Netatmo-API berücksichtigt jetzt die Einstellung „Timeout of an HTTP call“ (Minimum 1 s)
  - Fix: robustere Auswertung von API-Antworten (IO, Station/Module, Konfigurator)
  - Fix: fehlende Station bzw. fehlende Daten setzen die Alarm-Variablen wieder an der Station (statt am Basismodul)
  - Fix: Wunderground: Temperaturen ≤ 0 °C (und der Taupunkt dazu) werden übertragen, Zeitstempel in UTC
  - Fix: Windrichtung als Text ohne „Deprecated“-Meldung unter PHP 8.x
  - Fix: NetatmoWeather_CalcAbsolutePressure() gibt keine Debug-Ausgabe mehr aus
  - Fix: Status-WebHook berücksichtigt eine deaktivierte Instanz und funktioniert auch mit Query-String
  - Fix: Login (Developer-Key): der `state` des OAuth-Callbacks wird geprüft (max. 1 h gültig, nach erfolgreichem Login verbraucht; eine offene Instanz-Konfiguration wird danach neu geladen, damit der Login-Button wieder gültig ist); ein erneut geladener alter Callback wird abgewiesen und ändert den Instanz-Status nicht mehr; ein fehlgeschlagener Login ändert den Status nicht, solange noch ein gültiger Access-Token vorhanden ist
  - interne Änderungen
    - Versions-Historie aus der README in CHANGELOG.md verschoben
    - GitHub-Action (Style-Check) entfernt
  - update submodule CommonStubs
    - Fix: _GetArrayElem()_ liefert den Default, wenn die Daten kein Array sind
    - GitHub-Action und Submodul .style entfernt
    - Neu: _GetOAuthState()_, _CheckOAuthState()_, _ClearOAuthState()_ zur Prüfung des `state` beim OAuth-Login

- 1.52 @ 10.05.2026 11:48
  - Fix: Änderung von deprecated php code
  - Verbesserung: Verbindungstyp "über IP-Symcon" wird als "derzeit nicht funktionsfähig" ausgewiesen
  - Verbesserung: beim Löschen einer Instanz werden die zugehörigen WebHook- und WebOAuth-Einträge ebenfalls gelöscht
  - update submodule CommonStubs

- 1.51 @ 27.03.2026 14:48
  - Fix: Anpassung für IPS 9
  - update submodule CommonStubs

- 1.50 @ 17.12.2025 11:01
  - Verbesserung: HTTP-Aufrufe mit HTTP-Code 429 (too may requests) mehrfach wiederholen (analog zu fehlgeschlagenen HTTP-Aufrufen in v1.47)
  - update submodule CommonStubs

- 1.49.1 @ 03.09.2025 17:02
  - Korrektur: Änderung zu 1.49

- 1.49 @ 22.08.2025 07:31
  - Korrektur: API-Aufrufe an aktuelle Dokumentation angepasst

- 1.48 @ 17.07.2025 11:25
  - Änderung: API-Server wurden geändert (api.netatmo.net -> api.netatmo.com)

- 1.47 @ 12.04.2025 11:42
  - Verbesserung: ein aufgrund Nichterreichbarkeit des Servers fehlgeschlagener HTTP-Aufruf wird mehrfach wiederholt.
    Der Timeout des Abrufs und die Anzahl der Versuche und die Verzögerung zwischen den Versuchen kann nun eingestellt werden.
    Achtung: Hinweis zu diesen Einstellungen im README.md beachten

- 1.46 @ 03.01.2025 14:17
  - update submodule CommonStubs

- 1.45 @ 23.10.2024 17:06
  - Änderung: nach Wegfall des Passwort-basierten Logins (siehe v1.38) ist nun ein Login per OAuth-Login möglich; die manuelle Eingabe des "RefreshToken" entfällt bei aktiven Symcon-Connect.
  - update submodule CommonStubs

- 1.44 @ 01.08.2024 14:22
  - Änderung: nach Wegfall des Passwort-basierten Logins (siehe v1.38) nun die Konfiguration von Benutzerkennung und Passwort bereinigt
  - update submodule CommonStubs

- 1.43 @ 07.02.2024 17:56
  - Fix: Absicherung von Zugriffen auf andere Instanzen in Konfiguratoren

- 1.42 @ 29.01.2024 11:02
  - Änderung: Medien-Objekte haben zur eindeutigen Identifizierung jetzt ebenfalls ein Ident
  - Neu: Schalter, um Daten zu API-Aufrufen zu sammeln
    Die API-Aufruf-Daten stehen nun in einem Medienobjekt zur Verfügung
  - update submodule CommonStubs

- 1.41 @ 10.12.2023 11:01
  - Neu: ab IPS-Version 7 ist im Konfigurator die Angabe einer Import-Kategorie integriert, daher entfällt die bisher vorhandene separate Einstellmöglichkeit

- 1.40 @ 03.11.2023 18:22
  - Neu: Ermittlung von Speicherbedarf und Laufzeit (aktuell und für 31 Tage) und Anzeige im Panel "Information"
  - Verbesserung: das Panel für die Module der STation ist nun direkt unter der "Basis-Konfiguration"
  - Fix: die Statistik der ApiCalls wird nicht mehr nach uri sondern nur noch host+cmd differenziert
  - Fix: Fehler abgefangen, das unter unklaren Umständen "time_utc" manchmal nicht übermittelt wird
  - update submodule CommonStubs

- 1.39 @ 15.08.2023 10:03
  - Fix: Wertebereich diverser Variablenprofile angepasst
    - Netatmo.Temperatur: -10..30 -> -25..45 °C
    - Netatmo.Humidity: n/a -> 0..100 %
    - Netatmo.absHumidity: n/a -> 0..80 g/m³
    - Netatmo.Dewpoint: 0..30 -> -10..40 °C
    - Netatmo.Heatindex: 0..100 -> 0..60 °C
    - Netatmo.WindSpeed: 0..100 -> 0..150 km/h
  - update submodule CommonStubs

- 1.38 @ 15.07.2023 15:49
  - Hotfix: Umgehung des Problems, das ein Login mit Entwicklerschlüssel nicht mehr möglich ist

- 1.37 @ 04.07.2023 14:44
  - Fix: Schreibfehler korrigiert
  - Vorbereitung auf IPS 7 / PHP 8.2
  - update submodule CommonStubs
    - Absicherung bei Zugriff auf Objekte und Inhalte

- 1.36.3 @ 12.10.2022 14:44
  - Konfigurator betrachtet nun nur noch Geräte, die entweder noch nicht angelegt wurden oder mit dem gleichen I/O verbunden sind
  - update submodule CommonStubs

- 1.36.2 @ 11.10.2022 14:05
  - Fix: Login per OAuth funktionierte nicht mehr

- 1.36.1 @ 07.10.2022 13:59
  - update submodule CommonStubs
    Fix: Update-Prüfung wieder funktionsfähig

- 1.36 @ 07.09.2022 15:27
  - Fix: Variablenprofil 'Netatmo.absHumidity'
  - Fix: Statuscodes falsch nummeriert
  - update submodule CommonStubs

- 1.35.1 @ 16.08.2022 10:10
  - update submodule CommonStubs
    Fix: in den Konfiguratoren war es nicht möglich, eine Instanz direkt unter dem Wurzelverzeichnis "IP-Symcon" zu erzeugen

- 1.35 @ 09.07.2022 17:25
  - einige Funktionen (GetFormElements, GetFormActions) waren fehlerhafterweise "protected" und nicht "private"
  - interne Funktionen sind nun private und ggfs nur noch via IPS_RequestAction() erreichbar
  - Fix: Angabe der Kompatibilität auf 6.2 korrigiert
  - Verbesserung: IPS-Status wird nur noch gesetzt, wenn er sich ändert
  - update submodule CommonStubs
    Fix: Ausgabe des nächsten Timer-Zeitpunkts
    Fix: keine korrekte Registrierung für OAuth

- 1.34.3 @ 17.05.2022 15:38
  - update submodule CommonStubs
    Fix: Absicherung gegen fehlende Objekte

- 1.34.2 @ 16.05.2022 11:45
  - verbessertes Verhalten bei einem HTTP-Fehler

- 1.34.1 @ 10.05.2022 15:06
  - update submodule CommonStubs
  - SetLocation() -> GetConfiguratorLocation()
  - weitere Absicherung ungültiger ID's

- 1.34 @ 03.05.2022 15:27
  - Anpassungen an IPS 6.2 (Prüfung auf ungültige ID's)
  - IPS-Version ist nun minimal 6.0
  - Anzeige der Referenzen der Instanz incl. Statusvariablen und Instanz-Timer
  - Implememtierung einer Update-Logik
  - diverse interne Änderungen

- 1.33 @ 21.08.2021 15:13
  - bei fehlendem 'module_module' Name der Instanz verwenden

- 1.32 @ 14.07.2021 18:06
  - Zugriff auf 'module_type' abgesichert
  - Schalter "Instanz ist deaktiviert" umbenannt in "Instanz deaktivieren"

- 1.31 @ 25.12.2020 14:27
  - PHP_CS_FIXER_IGNORE_ENV=1 in github/workflows/style.yml eingefügt
  - es kann sein, das das Element 'module_name' in den Daten fehlt

- 1.30 @ 30.10.2020 13:50
  - es kann sein, das das Element 'station_name' in den Daten fehlt

- 1.29 @ 09.10.2020 10:44
  - kleine redaktionelle Korrektur
  - LICENSE.md hinzugefügt
  - bei HTTP-Error 403 (FORBIDDEN), 15m warten
  - CURL-Handling verbessert
    - bei curl-error bis zu 2x wiederholen
	- bei CURLE_COULDNT_RESOLVE_HOST dns-lookup machen
  - Nutzung von HasActiveParent(): Anzeige im Konfigurationsformular sowie entsprechende Absicherung von SendDataToParent()
  - intere Funktionen sind nun "private"
  - lokale Funktionen aus common.php in locale.php verlagert
  - Traits des Moduls haben nun Postfix "Lib"
  - define's durch statische Klassen-Variablen ersetzt
  - fehlende 'dashboard_data' und 'modules' abgefangen

- 1.28 @ 08.04.2020 12:18
  - define's durch statische Klassen-Variablen ersetzt

- 1.27 @ 06.03.2020 20:14
  - Wechsel des Verbindungstyp wird nun automatisch erkannt
  - Verwendung des OAuth-AccessToken korrigiert

- 1.26 @ 25.02.2020 08:31
  - Bugfix: bei inaktiver Instanz wurde der falsche Timer auf 0 gesetzt

- 1.25 @ 19.02.2020 21:39
  - Bugfix zu 1.23: Problem beim Ablauf des Access-Tokens

- 1.24 @ 14.02.2020 11:26
  - Bugfix zu 1.23: Zugriff mit Entwicklerschlüssel funktionierte nicht
  - Funktion in der IO-Konfiguration, um die Token zu löschen

- 1.23 @ 12.02.2020 16:53
  - Ergänzung um die Möglichkeit per OAuth anzumelden
    Achtung: in der IO-Instanz den Verbindungstyp nach dem Update auf _Developer Key_ setzen!
  - Prefix _NetatmoWeatherIO_, _NetatmoWeatherConfig_ und _NetatmoWeatherDevice_ in _NetatmoWeather_ geändert
    Achtung: wenn man Funktionen von diesem Modul in Scripten benutzt, muss der Prefix angepasst werden!
  - Umbau der Konfiguration auf eine 2-stufige Konfiguration (Konfigurator legt nur die Station an, dort werden dann die zugehörigen Module angeboten)

- 1.22 @ 06.01.2020 11:17
  - Nutzung von RegisterReference() für im Modul genutze Objekte (Scripte, Kategorien etc)

- 1.21 @ 30.12.2019 10:56
  - Anpassungen an IPS 5.3
    - Formular-Elemente: 'label' in 'caption' geändert

- 1.20 @ 10.10.2019 17:27
  - Anpassungen an IPS 5.2
    - IPS_SetVariableProfileValues(), IPS_SetVariableProfileDigits() nur bei INTEGER, FLOAT
    - Dokumentation-URL in module.json
  - Umstellung auf strict_types=1
  - Umstellung von StyleCI auf php-cs-fixer

- 1.19 @ 09.08.2019 14:32
  - Schreibfehler korrigiert

- 1.18 @ 12.07.2019 15:29
  - Klarstellung zur Einrichtung/Bedeutung der Netatmo-App

- 1.17 @ 16.06.2019 17:42
  - HTTP-Error 403 abgefangen (neuen Token erzwingen)
  - Anpassung IPS 5.1: Korrektur der GUID's (_parentRequirements_ in _NetatmoWeatherDevice_)

- 1.16 @ 23.04.2019 17:08
  - Konfigurator um Sicherheitsabfrage ergänzt

- 1.15 @ 31.03.2019 11:20
  - Zugriff auf alle Datenfelder abgesichert

- 1.14 @ 29.03.2019 16:19
  - SetValue() abgesichert

- 1.13 @ 22.03.2019 10:27
  - Anpassungen IPS 5
  - Schalter, um ein Modul (temporär) zu deaktivieren
  - form.json in GetConfigurationForm() abgebildet
  - Konfigurations-Element IntervalBox -> NumberSpinner

- 1.12 @ 10.02.2019 11:16
  - verbesserte Absicherung des Upload zu Wunderground

- 1.11 @ 23.01.2019 18:18
  - curl_errno() abfragen

- 1.10 @ 20.01.2019 14:12
  - Abfangen von fehlenden Daten in der Antwort vom Netatmo-Server<br>
    Hintergrund: wenn ein Modul nicht mehr kommuniziert fehlt das Element _dashboard_data_ in den Daten.

- 1.9 @ 22.12.2018 12:20
  - Fehler in der http-Kommunikation nun nicht mehr mit _echo_ (also als **ERROR**) sondern mit _LogMessage_ als **NOTIFY**

- 1.8 @ 21.12.2018 13:10
  - Standard-Konstanten verwenden

- 1.7 @ 20.11.2018 17:38
  - das Netatmo-API-Interface hat sich anscheinend geändert, die jetzt als _deprecated_ gekennzeichnete Funktion _Devicelist_ liefert seit heute ein anderes Format.<br>
	Das Modul ist nun auf die Funktion 'Getstationsdata' umgestellt.

- 1.6 @ 18.11.2018 12:28
  - da Netatmo häufiger ein Server-Error meldet wird optional erst nach dem X. Fehler reagiert
  - I/O-Fehler werden nicht mehr an die Instanzen weitergeleitet

- 1.5 @ 02.10.2018 18:19 
  - Berechnung in _ConvertWindSpeed2Strength()_ war fehlerhaft
  - Text in _ConvertWindStrength2Text()_ wurde nicht übersetzt

- 1.4 @ 29.09.2018 13:41 
  - Ballterie-Alarm erst ab _low_
  - Schreibfehler in der GUI

- 1.3 @ 10.09.2018 15:43
  - Schreibfehler in der Dokumentation

- 1.2 @ 01.09.2018 15:09
  - Fehlermeldung 'unknown trend' erscheint nicht mehr im Log (ist nur ein Hinweis, das von Netatmo kein Trend geliefert wurde)

- 1.1 @ 22.08.2018 16:59
  - Anpassungen IPS 5, Abspaltung Branch _ips_4.4_
  - Versionshistorie dazu
  - define's der Variablentypen
  - Schaltfläche mit Link zu README.md in den Konfigurationsdialogen

- 1.0 @ 03.04.2018 17:59
  - Initiale Version
