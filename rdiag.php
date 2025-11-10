<?php
function out($s){echo $s.PHP_EOL;}
function showRoute($r){
  $name=$r->getName(); $uri=$r->uri(); $m=$r->methods()[0]??''; $act=$r->getActionName();
  out("$m $uri | $name | $act");
  $uses=$r->getAction()['uses']??null;
  if ($uses instanceof Closure){
    $ref=new ReflectionFunction($uses); out($ref->getFileName().':'.$ref->getStartLine());
  } elseif (is_string($uses) && strpos($uses,'@')!==false){
    [$cls,$meth]=explode('@',$uses,2);
    if (class_exists($cls) && method_exists($cls,$meth)){
      $ref=new ReflectionMethod($cls,$meth); out($ref->getFileName().':'.$ref->getStartLine());
    }
  } elseif (is_string($act) && strpos($act,'@')!==false){
    [$cls,$meth]=explode('@',$act,2);
    if (class_exists($cls) && method_exists($cls,$meth)){
      $ref=new ReflectionMethod($cls,$meth); out($ref->getFileName().':'.$ref->getStartLine());
    }
  }
  out('----');
}

require __DIR__.'/vendor/autoload.php';
$app = require __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$routes = app('router')->getRoutes();
$target = 'filament.app.auth.logout';
foreach ($routes as $r){ if ($r->getName()===$target) showRoute($r); }

$names=[];
foreach ($routes as $r){ $n=$r->getName()??''; if($n){ $names[$n]=($names[$n]??0)+1; } }
$dups=array_filter($names, fn($c)=>$c>1);
out('DUP_COUNT='.count($dups));
foreach ($dups as $n=>$c){ out("$n x$c"); }
