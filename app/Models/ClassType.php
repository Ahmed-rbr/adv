<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassType extends Model
{
    //

    public function scheduledClasess(){
return $this->hasMany(ScheduledClasess::class);

    }
}
