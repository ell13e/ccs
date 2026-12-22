<?php
/* Every path through Finding what fits, run through the finder's own PHP
   (inc/care-finder.php), with the template's result decisions mirrored.
   Usage: php run.php THEME_DIR SHARD NSHARDS [LIMIT] > out.json */
define('ABSPATH','/'); define('OBJECT','OBJECT');
$THEME=$argv[1]; $SHARD=(int)$argv[2]; $N=(int)$argv[3]; $LIMIT=isset($argv[4])?(int)$argv[4]:0;
function __($s){return $s;} function esc_html__($s){return $s;} function _n($a,$b,$n){return $n==1?$a:$b;}
function add_action(){} function get_template_directory(){return $GLOBALS['THEME'];}
const PUBLISHED=['complex-care','respite-care','domiciliary-care','brain-injury-care','spinal-injury-care','cerebral-palsy-care','nursing-care','cancer-care','parkinsons-care','stroke-care','dementia-care','younger-adults-care','long-term-care','elderly-care','personal-care','disability-care','continuous-care','overnight-care','palliative-care','companionship-care'];
class WP_Post{public $post_name;public $post_status='publish';}
function get_page_by_path($slug,$o=null,$t=null){ static $c=[]; if(!in_array($slug,PUBLISHED,true)) return null; if(!isset($c[$slug])){$p=new WP_Post;$p->post_name=$slug;$c[$slug]=$p;} return $c[$slug]; }
function ccs_fee_schedule(){ static $s=null; if($s) return $s;
  $raw="Help at home | 7am to 10pm | £36.38 | £43.31\nHelp at home | 10pm to 7am | £42.16 | £51.54\nComplex care | 7am to 10pm | £40.43 | £48.51\nComplex care | 10pm to 7am | £46.20 | £53.13\nNights | Sleep-in night | £242.49 | £242.49\nNights | Complex sleep-in night | £287.74 | £307.82\nNights | Waking night | £323.00 | £323.00\nNights | Complex waking night | £323.00 | £350.92";
  foreach(explode("\n",$raw) as $l){$c=array_map('trim',explode('|',$l)); $s[$c[0]][]=['label'=>$c[1],'weekday'=>$c[2],'weekend'=>$c[3],'night'=>(bool)preg_match('/\bnight\b/i',$c[1])];} return $s; }
require $THEME.'/inc/care-finder.php';
$Q=ccs_care_finder_questions(); $ORDER=array_keys($Q); $SEARCH=ccs_care_finder_search_when();

/* Mirror of page-templates/template-care-finder.php result logic. Returns
   [shape, problems]. Phone and hours are set, office open (closed lines
   are time-dependent and only append). */
function classify(array $a, array $conds){
  global $Q;
  $m=ccs_care_finder_match_items($conds); $unknown=$m['unknown'];
  $who=$a['who']??''; $why=('pro'===$who||!isset($a['why']))?'':$a['why'];
  $child='child'===$who; $exit=ccs_care_finder_exit($a);
  $services=ccs_care_finder_services($a,$m['services']);
  $end=false; // End of life is its own ending since 22 Dec 2026.
  $crisis=''===$exit&&isset($a['soon'])&&'days'===$a['soon'];
  if(in_array($exit,['pro','switch','urgent','end','out'],true)) $services=[];
  $notes=''===$exit?ccs_care_finder_notes($a):[];
  $est=''===$exit&&$services?ccs_care_finder_estimate($a):null;
  $extra='';
  if($exit==='pro'){$head='Referring someone to us';$lede='pro';}
  elseif($exit==='switch'){$head='Changing care provider';$lede='switch';}
  elseif($exit==='urgent'){$head='Get help now';$lede='urgent';}
  elseif($exit==='end'){$head='Care at the end of life';$lede='end: GP, district nurse or hospice';}
  elseif($exit==='out'){$head='We might be a little too far away';$lede='out';}
  else{
    $head=$services&&!$unknown?'Care that may fit':'Let’s talk it through';
    if($end){ $head=$exit==='end'?'Care at the end of life':$head; $lede='end: call us';}
    elseif($crisis){ $lede='within days: can’t start that soon'; $extra='If care can wait…';}
    elseif($child&&!$services){ $lede='child: tell us in a consultation';}
    elseif($unknown){ $lede='unknown condition: tell us'.($services?' + these fit your other answers':'');}
    else{ $lede=$services?'starting point, not a decision':'That’s fine. Not knowing is what the consultation is for';
      if($why==='planning'&&$services) $lede='planning: no rush';}
  }
  $lost=null; $lede2='';
  $keep=($end)||($crisis)||($why==='planning'&&$services);
  if($est&&$services&&!$unknown&&!$child){
    $first=$services[0]->post_name;
    if(!$est['health']&&!empty($est['total'])){ $fig='rough idea, not a price'.(count($services)>1?' (+ with X alongside)':''); $head="[first care], around [£] a week"; if($keep) $lede2=$fig; else {$lost=$lede; $lede=$fig;} }
    elseif($est['health']){ $fig='health needs: no figure, NHS CHC may pay'.(count($services)>1?' (+ with X alongside)':''); $head='[first care] may fit'; if($keep) $lede2=$fig; else {$lost=$lede; $lede=$fig;} }
  }
  $fold_est=$est&&!$est['health'];
  $email=''===$exit&&$services; $book=in_array($exit,['','end'],true);
  $links=in_array($exit,['pro','switch','out'],true);
  $svc=implode(', ',array_map(fn($p)=>$p->post_name,$services));
  $p=[];
  if(!$services&&!$links&&$exit!=='urgent') $p[]='NOTHING: no care, no links, no cost, no email';
  $email_lede=!$email?'':($fold_est?'estimate':($est&&$est['health']?'paid for':'worth knowing'));
  if($lost&&$lost!==$lede&&in_array($lost,['within days: can’t start that soon'],true)) $p[]='LOST MESSAGE: "'.$lost.'" replaced by the figure'.($extra?' (its follow-on line is left hanging)':' (the office-closed line is left hanging when the office is shut)');
  if($lost==='planning: no rush') $p[]='lost "no rush" planning line';
  if($svc===''&&$exit===''&&!$unknown&&!$child) {}
  $shape=json_encode(['exit'=>$exit,'head'=>$head,'lede'=>$lede,'extra'=>$extra,'services'=>$svc,'cost'=>$fold_est?($est['total']?'weekly figure':'hourly rates only'):($est&&$est['health']?'none (health)':'none'),'email'=>$email_lede,'lede2'=>$lede2,'book'=>$book,'notes'=>count($notes)],JSON_UNESCAPED_UNICODE);
  return [$shape,$p];
}
function subsets($opts){ $real=array_values(array_diff($opts,['unsure'])); $out=in_array('unsure',$opts,true)?[['unsure']]:[]; $n=count($real);
  for($mask=1;$mask<(1<<$n);$mask++){ $s=[]; for($i=0;$i<$n;$i++) if($mask&(1<<$i)) $s[]=$real[$i]; $out[]=$s; } return $out; }
function walk($i,$a){ global $Q,$ORDER;
  if($i>0 && ccs_care_finder_exit($a)!==''){ yield $a; return; }
  if($i===count($ORDER)){ yield $a; return; }
  $name=$ORDER[$i]; $q=$Q[$name];
  if(!ccs_care_finder_applies($q,$a)){ yield from walk($i+1,$a); return; }
  $choices=!empty($q['multi'])?subsets(array_keys($q['options'])):array_map(fn($o)=>$o,array_keys($q['options']));
  foreach($choices as $c){ $b=$a; $b[$name]=$c; yield from walk($i+1,$b); }
}
$shapes=[]; $n=0;
$labels=array_keys(ccs_care_finder_conditions());
$variants=array_merge(array_map(fn($l)=>[$l],$labels),[['Glaucoma'],['Stroke','Glaucoma'],['Stroke','Dementia']]);
$all=json_decode(file_get_contents('condkeys.json'),true);
foreach($all as $idx=>$a){ if($idx % $N !== $SHARD) continue;
  foreach($variants as $v){ $n++; [$shape,$p]=classify($a,$v); $sk=$shape.' | conditions: '.(count($v)>1||!in_array($v[0],$labels,true)?implode('+',$v):'listed');
    if(!isset($shapes[$sk])) $shapes[$sk]=['n'=>0,'problems'=>$p,'example'=>$a,'conds'=>$v]; $shapes[$sk]['n']++; } }
echo json_encode(['runs'=>$n,'shapes'=>$shapes],JSON_UNESCAPED_UNICODE);
