<?php

require_once __DIR__."/AbstractSiteInfo.php";
class SiteClient extends AbstractSiteInfo
{

    private $info;

    public function __construct()
    {
        $this->info = [];
        $this->info[] = "première client";  // infos de base
        $this->info[] = "deuxieme client";  // infos de base
    }

    public function __toString()
    {
        $chaine = "";
        foreach ($this->info as $value) {
            $chaine .= $value . " ";
        }
        return $chaine . "br";
    }

    public function ajouteInfo($nouvelleInfo): array
    {
        $this->info[] = $nouvelleInfo;
        return $this->info;
    }


    public function getInfo(): array
    {
        return $this->info;
    }


    public function setInfo($info)
    {
        $this->info = $info;
    }
}


