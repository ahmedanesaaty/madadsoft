<?php

namespace App\Traits;

trait HasSubNavigation
{
    //
    public function getSubNavigation():array{

        if(filled($cluster=static::getCluster()))
        {
            return $this->generateNavigationItems($cluster::getClusteredComponents());
        }
        return [];
    }
}
