<?php
/**
 * Deployment configuration file.
 * 
 * Put the files of the new update into the ~/deploy/update directory.
 * Go to the deployment section in the admin panel.
 * Run the current deployment, including new migrations.
 * Before deployment, a new backup will be saved into the ~/deploy/backups directory.
 */

return [

    //Main flag indicating that deployment is allowed
    'allowed' => false,

    //List of IP addresses allowed to deploy
    'allowed_ips' => [],

    //Allows running migrations found in the new deployment
    'run_migrations' => true,
    
    //Event method to call before the deployment starts
    'beforeDeploy' => function(Deploy $deploy)
    {
        /**
         * Everything is available in the beforeDeploy and afterDeploy methods:
         * 
         * Registry::get('ParameterName');
         * $model = new ModelName();
         * Filemanager::copyDirectory();
         * ...
         */
    },

    //Event method to call after the deployment is finished
    'afterDeploy' => function(Deploy $deploy)
    {
        Cache::emptyCacheDirectory();
    }
];