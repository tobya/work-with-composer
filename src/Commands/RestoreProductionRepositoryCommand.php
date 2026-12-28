<?php

  namespace Tobya\WorkWithComposer\Commands;

  use Illuminate\Console\Command;
  use Illuminate\Support\Facades\Artisan;
  use Illuminate\Support\Facades\Process;
  use Tobya\WorkWithComposer\Facades\WorkStore;
  use Tobya\WorkWithComposer\Facades\Composer;

  class RestoreProductionRepositoryCommand extends Command
  {
    protected $signature = 'wwcomposer:restore-production';

    protected $description = 'Restore a production repository';

    public function handle(): void
    {
      $list = WorkStore::RepositoryList();


      $reponame = $this->choice('Which repository do you want to restore?', $list->toArray());
    //  echo "\n $repoindex\n ====================== \n";
    //  $reponame = $list[$repoindex];
      $repoInfo = WorkStore::Repository($reponame);

      $productionInfo = $repoInfo['production'];

      Composer::set("require.$reponame", $productionInfo['last_known_version']);


      $allRepositories = Composer::get('repositories');
      unset($allRepositories[$reponame]);

      if (count($allRepositories) === 0) {

        Composer::unset("repositories", $allRepositories);
      } else {

        Composer::set("repositories", $allRepositories);
      }



      $this->info('Repository restored: ' . $reponame . ' ' . $productionInfo['last_known_version']);


        $this->info('Don\'t forget to composer require your package');
        $this->info('Composer require ' . $reponame);

        if ($this->confirm('Do you wish to run composer require now?' ,false) ){

           $output = Process::run('composer require ' . $reponame , function ($in, $output) {

           $this->output->write($output);
           });
        }




    }
  }
