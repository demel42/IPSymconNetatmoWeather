<?php

declare(strict_types=1);

trait NetatmoWeatherLocalLib
{
    public static $IS_NODATA = IS_EBASE + 10;
    public static $IS_UNAUTHORIZED = IS_EBASE + 11;
    public static $IS_FORBIDDEN = IS_EBASE + 12;
    public static $IS_SERVERERROR = IS_EBASE + 13;
    public static $IS_HTTPERROR = IS_EBASE + 14;
    public static $IS_INVALIDDATA = IS_EBASE + 15;
    public static $IS_NOSTATION = IS_EBASE + 16;
    public static $IS_STATIONMISSING = IS_EBASE + 17;
    public static $IS_NOLOGIN = IS_EBASE + 18;

    private function GetFormStatus()
    {
        $formStatus = $this->GetCommonFormStatus();

        $formStatus[] = ['code' => self::$IS_NODATA, 'icon' => 'error', 'caption' => 'Instance is inactive (no data)'];
        $formStatus[] = ['code' => self::$IS_UNAUTHORIZED, 'icon' => 'error', 'caption' => 'Instance is inactive (unauthorized)'];
        $formStatus[] = ['code' => self::$IS_FORBIDDEN, 'icon' => 'error', 'caption' => 'Instance is inactive (forbidden)'];
        $formStatus[] = ['code' => self::$IS_SERVERERROR, 'icon' => 'error', 'caption' => 'Instance is inactive (server error)'];
        $formStatus[] = ['code' => self::$IS_HTTPERROR, 'icon' => 'error', 'caption' => 'Instance is inactive (http error)'];
        $formStatus[] = ['code' => self::$IS_INVALIDDATA, 'icon' => 'error', 'caption' => 'Instance is inactive (invalid data)'];
        $formStatus[] = ['code' => self::$IS_NOSTATION, 'icon' => 'error', 'caption' => 'Instance is inactive (no station)'];
        $formStatus[] = ['code' => self::$IS_STATIONMISSING, 'icon' => 'error', 'caption' => 'Instance is inactive (station missing)'];
        $formStatus[] = ['code' => self::$IS_NOLOGIN, 'icon' => 'error', 'caption' => 'Instance is inactive (not logged in)'];

        return $formStatus;
    }

    public static $STATUS_INVALID = 0;
    public static $STATUS_VALID = 1;
    public static $STATUS_RETRYABLE = 2;

    private function CheckStatus()
    {
        switch ($this->GetStatus()) {
            case IS_ACTIVE:
                $class = self::$STATUS_VALID;
                break;
            case self::$IS_NODATA:
            case self::$IS_UNAUTHORIZED:
            case self::$IS_FORBIDDEN:
            case self::$IS_SERVERERROR:
            case self::$IS_HTTPERROR:
            case self::$IS_INVALIDDATA:
                $class = self::$STATUS_RETRYABLE;
                break;
            default:
                $class = self::$STATUS_INVALID;
                break;
        }

        return $class;
    }

    public static $CONNECTION_UNDEFINED = 0;
    public static $CONNECTION_OAUTH = 1;
    public static $CONNECTION_DEVELOPER = 2;

    public static $WIFI_BAD = 0;
    public static $WIFI_AVERAGE = 1;
    public static $WIFI_GOOD = 2;
    public static $WIFI_HIGH = 3;

    public static $SIGNAL_STATUS_VERYLOW = 0;
    public static $SIGNAL_STATUS_LOW = 1;
    public static $SIGNAL_STATUS_MEDIUM = 2;
    public static $SIGNAL_STATUS_HIGH = 3;
    public static $SIGNAL_STATUS_FULL = 4;

    public static $BATTERY_EMPTY = 0;
    public static $BATTERY_LOW = 1;
    public static $BATTERY_MEDIUM = 2;
    public static $BATTERY_HIGH = 3;
    public static $BATTERY_FULL = 4;
    public static $BATTERY_MAX = 5;

    public static $TREND_DOWN = -1;
    public static $TREND_STABLE = 0;
    public static $TREND_UP = 1;

    // Definition der eigenen Variablenprofile (für CreateVarProfile() bzw. VarProfile2Presentation())
    private function ModuleVarProfile(string $ident)
    {
        switch ($ident) {
            case 'Netatmo.Temperatur':
                $def = [
                    'varType'      => VARIABLETYPE_FLOAT,
                    'suffix'       => ' °C',
                    'min'          => -25,
                    'max'          => 45,
                    'stepSize'     => 0,
                    'digits'       => 1,
                    'icon'         => 'Temperature',
                    'associations' => [],
                ];
                break;
            case 'Netatmo.Humidity':
                $def = [
                    'varType'      => VARIABLETYPE_FLOAT,
                    'suffix'       => ' %',
                    'min'          => 0,
                    'max'          => 100,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => 'Drops',
                    'associations' => [],
                ];
                break;
            case 'Netatmo.absHumidity':
                $def = [
                    'varType'      => VARIABLETYPE_FLOAT,
                    'suffix'       => ' g/m³',
                    'min'          => 0,
                    'max'          => 80,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => 'Drops',
                    'associations' => [],
                ];
                break;
            case 'Netatmo.Dewpoint':
                $def = [
                    'varType'      => VARIABLETYPE_FLOAT,
                    'suffix'       => ' °C',
                    'min'          => -10,
                    'max'          => 40,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => 'Drops',
                    'associations' => [],
                ];
                break;
            case 'Netatmo.Heatindex':
                $def = [
                    'varType'      => VARIABLETYPE_FLOAT,
                    'suffix'       => ' °C',
                    'min'          => 0,
                    'max'          => 60,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => 'Temperature',
                    'associations' => [],
                ];
                break;
            case 'Netatmo.Pressure':
                $def = [
                    'varType'      => VARIABLETYPE_FLOAT,
                    'suffix'       => ' mbar',
                    'min'          => 500,
                    'max'          => 1200,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => 'Gauge',
                    'associations' => [],
                ];
                break;
            case 'Netatmo.WindSpeed':
                $def = [
                    'varType'      => VARIABLETYPE_FLOAT,
                    'suffix'       => ' km/h',
                    'min'          => 0,
                    'max'          => 150,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => 'WindSpeed',
                    'associations' => [],
                ];
                break;
            case 'Netatmo.WindStrength':
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => ' bft',
                    'min'          => 0,
                    'max'          => 13,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => 'WindSpeed',
                    'associations' => [],
                ];
                break;
            case 'Netatmo.WindAngle':
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => ' °',
                    'min'          => 0,
                    'max'          => 360,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => 'WindDirection',
                    'associations' => [],
                ];
                break;
            case 'Netatmo.WindDirection':
                $def = [
                    'varType'      => VARIABLETYPE_STRING,
                    'suffix'       => '',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => 'WindDirection',
                    'associations' => [],
                ];
                break;
            case 'Netatmo.Rainfall':
                $def = [
                    'varType'      => VARIABLETYPE_FLOAT,
                    'suffix'       => ' mm',
                    'min'          => 0,
                    'max'          => 60,
                    'stepSize'     => 0,
                    'digits'       => 1,
                    'icon'         => 'Rainfall',
                    'associations' => [],
                ];
                break;
            case 'Netatmo.Noise':
                $associations = [
                    ['Wert' =>  0, 'Name' => '%d', 'Farbe' => 0x008040],
                    ['Wert' => 40, 'Name' => '%d', 'Farbe' => 0xFFFF31],
                    ['Wert' => 65, 'Name' => '%d', 'Farbe' => 0xFF8000],
                    ['Wert' => 95, 'Name' => '%d', 'Farbe' => 0xFF0000],
                ];
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => ' dB',
                    'min'          => 0,
                    'max'          => 130,
                    'stepSize'     => 0,
                    'digits'       => 1,
                    'icon'         => 'Speaker',
                    'associations' => $associations,
                ];
                break;
            case 'Netatmo.CO2':
                $associations = [
                    ['Wert' =>    0, 'Name' => '%d', 'Farbe' => 0x008000],
                    ['Wert' => 1000, 'Name' => '%d', 'Farbe' => 0xFFFF00],
                    ['Wert' => 1250, 'Name' => '%d', 'Farbe' => 0xFF8000],
                    ['Wert' => 1300, 'Name' => '%d', 'Farbe' => 0xFF0000],
                ];
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => ' ppm',
                    'min'          => 250,
                    'max'          => 2000,
                    'stepSize'     => 0,
                    'digits'       => 1,
                    'icon'         => 'Gauge',
                    'associations' => $associations,
                ];
                break;
            case 'Netatmo.Alarm':
                $associations = [
                    ['Wert' => false, 'Name' => $this->Translate('No'), 'Farbe' => -1],
                    ['Wert' => true, 'Name' => $this->Translate('Yes'), 'Farbe' => 0xEE0000],
                ];
                $def = [
                    'varType'      => VARIABLETYPE_BOOLEAN,
                    'suffix'       => '',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 1,
                    'icon'         => 'Alert',
                    'associations' => $associations,
                ];
                break;
            case 'Netatmo.Wifi':
                $associations = [
                    ['Wert' => self::$WIFI_BAD, 'Name' => $this->Translate('bad'), 'Farbe' => 0xEE0000],
                    ['Wert' => self::$WIFI_AVERAGE, 'Name' => $this->Translate('average'), 'Farbe' => 0xFFFF00],
                    ['Wert' => self::$WIFI_GOOD, 'Name' => $this->Translate('good'), 'Farbe' => 0x32CD32],
                    ['Wert' => self::$WIFI_HIGH, 'Name' => $this->Translate('high'), 'Farbe' => 0x228B22],
                ];
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => '',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 1,
                    'icon'         => 'Intensity',
                    'associations' => $associations,
                ];
                break;
            case 'Netatmo.RfSignal':
                $associations = [
                    ['Wert' => self::$SIGNAL_STATUS_VERYLOW, 'Name' => $this->Translate('very low'), 'Farbe' => 0xEE0000],
                    ['Wert' => self::$SIGNAL_STATUS_LOW, 'Name' => $this->Translate('low'), 'Farbe' => 0xFFA500],
                    ['Wert' => self::$SIGNAL_STATUS_MEDIUM, 'Name' => $this->Translate('medium'), 'Farbe' => 0xFFFF00],
                    ['Wert' => self::$SIGNAL_STATUS_HIGH, 'Name' => $this->Translate('high'), 'Farbe' => 0x32CD32],
                    ['Wert' => self::$SIGNAL_STATUS_FULL, 'Name' => $this->Translate('full'), 'Farbe' => 0x228B22],
                ];
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => '',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 1,
                    'icon'         => 'Intensity',
                    'associations' => $associations,
                ];
                break;
            case 'Netatmo.Battery':
                $associations = [
                    ['Wert' => self::$BATTERY_EMPTY, 'Name' => $this->Translate('empty'), 'Farbe' => 0xEE0000],
                    ['Wert' => self::$BATTERY_LOW, 'Name' => $this->Translate('low'), 'Farbe' => 0xFFA500],
                    ['Wert' => self::$BATTERY_MEDIUM, 'Name' => $this->Translate('medium'), 'Farbe' => 0xFFFF00],
                    ['Wert' => self::$BATTERY_HIGH, 'Name' => $this->Translate('high'), 'Farbe' => 0x32CD32],
                    ['Wert' => self::$BATTERY_FULL, 'Name' => $this->Translate('full'), 'Farbe' => 0x228B22],
                    ['Wert' => self::$BATTERY_MAX, 'Name' => $this->Translate('max'), 'Farbe' => 0x228B22],
                ];
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => '',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 1,
                    'icon'         => 'Intensity',
                    'associations' => $associations,
                ];
                break;
            case 'Netatmo.Trend':
                $associations = [
                    ['Wert' => self::$TREND_DOWN, 'Name' => $this->Translate('down'), 'Farbe' => -1],
                    ['Wert' => self::$TREND_STABLE, 'Name' => $this->Translate('stable'), 'Farbe' => -1],
                    ['Wert' => self::$TREND_UP, 'Name' => $this->Translate('up'), 'Farbe' => -1],
                ];
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => '',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 1,
                    'icon'         => '',
                    'associations' => $associations,
                ];
                break;
            default:
                $def = false;
                break;
        }
        return $def;
    }

    // Namen der eigenen (statischen) Variablenprofile
    private function ModuleVarProfileNames()
    {
        return [
            'Netatmo.Temperatur',
            'Netatmo.Humidity',
            'Netatmo.absHumidity',
            'Netatmo.Dewpoint',
            'Netatmo.Heatindex',
            'Netatmo.Pressure',
            'Netatmo.WindSpeed',
            'Netatmo.WindStrength',
            'Netatmo.WindAngle',
            'Netatmo.WindDirection',
            'Netatmo.Rainfall',
            'Netatmo.Noise',
            'Netatmo.CO2',
            'Netatmo.Alarm',
            'Netatmo.Wifi',
            'Netatmo.RfSignal',
            'Netatmo.Battery',
            'Netatmo.Trend',
        ];
    }

    private function InstallVarProfiles(bool $reInstall = false)
    {
        if ($reInstall) {
            $this->SendDebug(__FUNCTION__, 'reInstall=' . $this->bool2str($reInstall), 0);
        }

        $idents = $this->ModuleVarProfileNames();
        foreach ($idents as $ident) {
            $def = $this->ModuleVarProfile($ident);
            $this->CreateVarProfile($ident, $def['varType'], $def['suffix'], $def['min'], $def['max'], $def['stepSize'], $def['digits'], $def['icon'], $def['associations'], $reInstall);
        }
    }

    // Darstellung statt Variablenprofil (aufgerufen von CommonMaintainVariable(), nur wenn Darstellungen gewählt sind)
    private function ModuleMaintainVariable(string $ident, string $profile, bool $withAction)
    {
        $def = $this->ModuleVarProfile($profile);
        if ($def == false) {
            return null;
        }
        return $this->VarProfile2Presentation($def, $withAction);
    }
}
