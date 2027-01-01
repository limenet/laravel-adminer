<?php
/** Adminer - Compact database management
* @link https://www.adminer.org/
* @author Jakub Vrana, https://www.vrana.cz/
* @copyright 2007 Jakub Vrana
* @license https://www.apache.org/licenses/LICENSE-2.0 Apache License, Version 2.0
* @license https://www.gnu.org/licenses/gpl-2.0.html GNU General Public License, version 2 (one or other)
* @version 6.3.5
*/namespace
Adminer;if(isset($_GET["status"]))$_GET["variables"]=$_GET["status"];if(isset($_GET["import"]))$_GET["sql"]=$_GET["import"];const
VERSION="6.3.5";error_reporting(24575);set_error_handler(function($Bd,$Fd){return!!preg_match('~^Undefined (array key|offset|index)~',$Fd);},E_WARNING|E_NOTICE);if(!preg_match('~^(unsafe_raw)?$~',ini_get("filter.default"))||ini_get("filter.default_flags")){foreach(['_GET','_POST','_COOKIE','_SERVER']as$X){$bo=filter_input_array(constant("INPUT$X"),FILTER_UNSAFE_RAW);if($bo)$$X=$bo;}}$_COOKIE=array_filter($_COOKIE,'is_scalar');if(function_exists("mb_internal_encoding"))mb_internal_encoding("8bit");function
connection($h=null){return($h?:Db::$instance);}function
adminer(){return
Adminer::$instance;}function
driver(){return
Driver::$instance;}function
connect(){$mc=adminer()->credentials();$I=Driver::connect($mc[0],$mc[1],$mc[2]);return(is_object($I)?$I:null);}function
idf_unescape($u){if(!preg_match('~^[`\'"[]~',$u))return$u;$Dg=substr($u,-1);return
str_replace($Dg.$Dg,$Dg,substr($u,1,-1));}function
q($R){return
connection()->quote($R);}function
idx($Ea,$x,$l=null){return($Ea&&array_key_exists($x,$Ea)?$Ea[$x]:$l);}function
number($X){return
preg_replace('~[^0-9]+~','',$X);}function
int_type(){return'(tiny|small|medium|big)?int(eger|\d)?';}function
number_type(){return'(^('.int_type().'|decimal|numeric|number|real|(binary_|half_|scaled_)?float\d?|(binary_)?double( precision)?|(small)?money)$)';}function
text_type(){return'char|text'.(JUSH=="sql"?'|enum|set':'');}function
geometry_type(){return'^(geom|(multi)?(point|linestring|polygon))[a-z]*$';}function
is_user_type($V){return
in_array($V,idx(driver()->structuredTypes(),'User types',[]));}function
full_type_sql(array$n){$V=$n["type"];return(is_user_type($V)?idf_escape($V).substr($n["full_type"],strlen($V)):$n["full_type"]);}function
is_searchable(array$n,array$X){if(!isset($n["privileges"]["where"]))return
false;if(preg_match('~NULL$~',$X["op"]))return
true;$V=$n["type"];$tl=$X["val"];$Xa='binary$|bytea|raw|image|bfile|^vector$'.(JUSH=="mssql"?'|^timestamp$':'|^bit').(JUSH=="oracle"?'|^blob|^long|rowid':'');if(preg_match("~$Xa~",$V))return
false;if(JUSH=="pgsql"&&!preg_match('~'.text_type().'~',$V)){$qi="CAST(NULL AS $V)";if(driver()->convertSearch($qi,$X,$n)==$qi){if($X["op"]=="SQL")return
false;static$vl=[];$G="SELECT ".adminer()->selectSearchCondition($qi,$X["op"]?:"IN",$tl);if(!isset($vl[$G]))$vl[$G]=!!connection()->query($G);return$vl[$G];}}if(preg_match(number_type(),$V)){$si='-?\d+(\.\d+)?';$Jh='';if(preg_match('~IN$~',$X["op"])){$tl=preg_replace('~^\s*\(\s*(.*?)\s*\)\s*$~s','\1',$tl);$Jh="( *, *$si)*";}elseif($X["op"]=="BETWEEN")$Jh="\\s+AND\\s+$si";return
preg_match('~^'.$si.$Jh.'$~i',$tl);}if(preg_match('~^(small)?date|^timestamp~',$V))return
preg_match('~^\d+-\d+-\d+~',$tl);if(preg_match('~^time~',$V))return
preg_match('~^\d+:\d+~',$tl);if(preg_match('~^bool~',$V)||(JUSH=="mssql"&&$V=="bit"))return
preg_match('~^(t|f|true|false|[01])$~i',$tl);return
true;}function
bracket_escape($u,$Qa=false){static$Cn=[':'=>':1',']'=>':2','['=>':3','"'=>':4','='=>':5'];return
strtr($u,($Qa?array_flip($Cn):$Cn));}function
url_escape($R){static$Cn=[];if(!$Cn){$Cn=[' '=>'+'];foreach(str_split("\"'<>#%&+=?".ini_get("arg_separator.input"))as$ob)$Cn[$ob]=sprintf('%%%02X',ord($ob));for($s=0;$s<256;$s++){if($s<32||$s>126)$Cn[chr($s)]=sprintf('%%%02X',$s);}}return
strtr((string)$R,$Cn);}function
min_version($Do,$Zg="",$h=null){$h=connection($h);$Sl=$h->server_info;if($Zg&&preg_match('~([\d.]+)-MariaDB~',$Sl,$A)){$Sl=$A[1];$Do=$Zg;}return$Do&&version_compare($Sl,$Do)>=0;}function
charset(Db$g){return(min_version("5.5.3",0,$g)?"utf8mb4":"utf8");}function
ini_set($Si,$Y){return(function_exists('ini_set')?\ini_set($Si,$Y):false);}function
ini_bool($Rf){$X=ini_get($Rf);return(preg_match('~^(on|true|yes)$~i',$X)||(int)$X);}function
ini_bytes($Rf){$X=ini_get($Rf);switch(strtolower(substr($X,-1))){case'g':$X=(int)$X*1024;case'm':$X=(int)$X*1024;case'k':$X=(int)$X*1024;}return$X;}function
max_input_vars($J,$kj){$dh=(int)ini_get("max_input_vars");return($dh?(int)floor(($dh-$kj)/$J):0);}function
max_input_vars_error(){$Rf="max_input_vars";return
sprintf('Maximum number of allowed fields exceeded. Please increase %s.',"<b>$Rf = ".ini_get($Rf)."</b>");}function
sid(){static$I;if($I===null)$I=(SID&&!($_COOKIE&&ini_bool("session.use_cookies")));return$I;}function
set_password($Co,$N,$W,$E){if(is_string($E)&&!$_COOKIE["adminer_key"]){$uj=session_get_cookie_params();$_COOKIE["adminer_key"]=rand_string();cookie("adminer_key",$_COOKIE["adminer_key"],$uj["lifetime"]);}$_SESSION["pwds"][$Co][$N][$W]=(is_string($E)?[encrypt_string($E,$_COOKIE["adminer_key"])]:$E);}function
get_password(){$I=get_session("pwds");if(is_array($I))$I=($_COOKIE["adminer_key"]?decrypt_string($I[0],$_COOKIE["adminer_key"]):false);return$I;}function
get_val($G,$n=0,$Tb=null){$Tb=connection($Tb);$H=$Tb->query($G);if(!is_object($H))return
false;$J=$H->fetch_row();return($J?$J[$n]:false);}function
get_vals($G,$d=0){$I=[];$H=connection()->query($G);if(is_object($H)){while($J=$H->fetch_row())$I[]=$J[$d];}return$I;}function
get_key_vals($G,$h=null,$Wl=true){$h=connection($h);$I=[];$H=$h->query($G);if(is_object($H)){while($J=$H->fetch_row()){if($Wl)$I[$J[0]]=$J[1];else$I[]=$J[0];}}return$I;}function
get_rows($G,$h=null,$m="<p class='error'>"){$Tb=connection($h);$I=[];$H=$Tb->query($G);if(is_object($H)){while($J=$H->fetch_assoc())$I[]=$J;}elseif(!$H&&!$h&&$m&&(defined('Adminer\PAGE_HEADER')||$m=="-- "))echo$m.adminer()->error()."\n";return$I;}function
unique_array($J,array$w){foreach($w
as$v){if(preg_match("~^(PRIMARY|UNIQUE)$~",$v["type"])&&!$v["partial"]&&!$v["invalid"]){$I=[];foreach($v["columns"]as$x){if(!isset($J[$x]))continue
2;$I[$x]=$J[$x];}return$I;}}}function
where_function($He,$d,array$n){if($He=="md5")return
driver()->md5($d,$n)?:$d;return(in_array($He,driver()->functions)||in_array($He,driver()->grouping)?apply_sql_function($He,$d):$d);}function
where(array$Z,array$o=[]){$I=[];foreach((array)$Z["where"]as$x=>$X){$x=bracket_escape($x,true);$d=idf_escape($x);$n=idx($o,$x,[]);$ee=$n["type"];$eg=$n&&(is_blob($n)||preg_match('~binary~',$ee));$I[]=$d.($eg&&!is_utf8($X)?" = ".driver()->quoteBinary($X):(JUSH=="sql"&&$ee=="json"?" = CAST(".q($X)." AS JSON)":(JUSH=="pgsql"&&preg_match('~^jsonb?$~',$n["full_type"])?"::jsonb = ".q($X)."::jsonb":(JUSH=="pgsql"&&preg_match('~\.~',$ee)?"::text = ".q($X):(JUSH=="sql"&&is_numeric($X)&&preg_match('~\.~',$X)?" LIKE ".q($X):(JUSH=="mssql"&&!preg_match('~datetime|^timestamp$~',$ee)?" LIKE ".q(preg_replace('~[_%[]~','[\0]',$X)):" = ".unconvert_field($n,q($X))))))));if(JUSH=="sql"&&preg_match('~char|text~',$ee)&&preg_match("~[^ -@]~",$X))$I[]="$d = ".q($X)." COLLATE ".charset(connection())."_bin";}foreach((array)$Z["null"]as$x)$I[]=idf_escape($x)." IS NULL";foreach((array)$Z["col"]as$s=>$Eb){$X=idx($Z["val"],$s);$I[]=where_function(idx($Z["fun"],$s),idf_escape($Eb),idx($o,$Eb,[])).($X!==null?" = ".q($X):" IS NULL");}return
implode(" AND ",$I);}function
where_columns(array$o){$I=[];foreach((array)$_GET["null"]as$x)$I[$x]=true;foreach(array_keys((array)$_GET["where"])as$x)$I[bracket_escape($x,true)]=true;foreach((array)$_GET["col"]as$Eb)$I[$Eb]=true;return
array_intersect_key($I,$o);}function
where_check($X,array$o=[]){parse_str($X,$rb);return
where($rb,$o);}function
where_link($s,$d,$Y,$Pi="="){$Mi=($Y!==null?$Pi:"IS NULL");return"&where[$s][col]=".url_escape($d).($Mi!=first(adminer()->operators())?"&where[$s][op]=".url_escape($Mi):"")."&where[$s][val]=".url_escape($Y);}function
convert_fields(array$e,array$o,array$M=[]){$I="";foreach($e
as$x=>$X){if($M&&!in_array(idf_escape($x),$M))continue;$Fa=convert_field($o[$x]);if($Fa)$I
.=", $Fa AS ".idf_escape($x);}return$I;}function
cookie_path(){return
strtr(preg_replace('~\?.*~','',$_SERVER["REQUEST_URI"]),[";"=>"%3B",","=>"%2C"]);}function
cookie($B,$Y,$Ng=2592000){header("Set-Cookie: $B=".rawurlencode($Y).($Ng?"; expires=".gmdate("D, d M Y H:i:s",time()+$Ng)." GMT":"")."; path=".cookie_path().(HTTPS?"; secure":"").($B=="adminer_import"?"":"; HttpOnly")."; SameSite=lax",false);}function
php_error_text($m){return(ini_bool("html_errors")?html_entity_decode(strip_tags($m)):$m);}function
php_errors($ib){$Ed=[];set_error_handler(function($Bd,$m)use(&$Ed){$Ed[]=preg_replace('~^\w+\([^)]*\)( \[[^]]*])?:\s*~','',php_error_text($m));return
true;},E_WARNING|E_NOTICE);$ib();restore_error_handler();return$Ed;}function
get_url($ko,$cc){$Ed=php_errors(function()use($ko,$cc,&$I,&$hf){$http_response_header=null;$I=file_get_contents($ko,false,$cc);$hf=(function_exists('http_get_last_response_headers')?http_get_last_response_headers():$http_response_header);});return[$I,(preg_match('~^HTTP/[\d.]+ (\d+)~',idx($hf,0,''),$A)?$A[1]:''),(array)$hf,($I===false?implode("\n",$Ed):''),];}function
json_decode_exact($mg){$mg=str_replace(['\\\\','\\"'],['\\u005c','\\u0022'],$mg);$mg=preg_replace('~"(\\\\u0001[^"]*+")|"[^"]*+"(*SKIP)(*FAIL)~','"\\\\u0001$1',$mg);return
json_decode(preg_replace('~"[^"]*+"(*SKIP)(*FAIL)|-?\d[-+.\deE]*+~','"\\\\u0001$0"',$mg));}function
json_scalar($X){return(is_string($X)&&substr($X,0,1)=="\1"?substr($X,1):$X);}function
json_encode_exact($X,$qe=0){$mg=str_replace(['\\\\','\\"'],["\2","\3"],json_encode($X,$qe));$mg=preg_replace('~"\\\\u0001(-?\d[^"\\\\]*)"|(")\\\\u0001(\\\\u0001[^"]*+")|"[^"]*+"(*SKIP)(*FAIL)~','$1$2$3',$mg);return
str_replace(["\2","\3"],['\\\\','\\"'],$mg);}function
get_settings($gc){parse_str($_COOKIE[$gc],$Xl);return$Xl;}function
get_setting($x,$gc="adminer_settings",$l=null){return
idx(get_settings($gc),$x,$l);}function
save_settings(array$Xl,$gc="adminer_settings"){$Y=http_build_query($Xl+get_settings($gc));cookie($gc,$Y);$_COOKIE[$gc]=$Y;}function
restart_session(){if(!ini_bool("session.use_cookies")&&session_status()==PHP_SESSION_NONE)session_start();}function
stop_session($te=false){$no=ini_bool("session.use_cookies");if(!$no||$te){session_write_close();if($no&&ini_set("session.use_cookies",'0')===false)session_start();}}function&get_session($x){return$_SESSION[$x][DRIVER][SERVER][$_GET["username"]];}function
set_session($x,$X){$_SESSION[$x][DRIVER][SERVER][$_GET["username"]]=$X;}function
auth_url($Co,$N,$W,$k=null){$jo=remove_from_uri(implode("|",array_keys(SqlDriver::$drivers))."|username|ext|".($k!==null?"db|":"").($Co=='mssql'||$Co=='pgsql'?"":"ns|").session_name());preg_match('~([^?]*)\??(.*)~',$jo,$A);return"$A[1]?".(sid()?SID."&":"").($_GET["ext"]?"ext=".url_escape($_GET["ext"])."&":"").($Co!="server"||$N!=""?url_escape($Co)."=".url_escape($N)."&":"")."username=".url_escape($W).($k!=""?"&db=".url_escape($k):"").($A[2]?"&$A[2]":"");}function
is_ajax(){return($_SERVER["HTTP_X_REQUESTED_WITH"]=="XMLHttpRequest");}function
redirect($Vg,$th=null,$Q=303){if($th!==null){restart_session();$_SESSION["messages"][preg_replace('~^[^?]*~','',($Vg!==null?$Vg:$_SERVER["REQUEST_URI"]))][]=$th;}if($Vg!==null){if($Vg=="")$Vg=".";header("Location: $Vg",true,$Q);exit;}}function
query_redirect($G,$Vg,$th,$Fk=true,$Md=true,$Xd=false,$pn=""){if($Md){$P=microtime(true);$Xd=!connection()->query($G);$pn=format_time($P);}$mm=($G?adminer()->messageQuery($G,$pn,$Xd):"");if($Xd){adminer()->error
.=adminer()->error().$mm.script("messagesPrint();")."<br>";return
false;}if($Fk)redirect($Vg,$th.$mm);return
true;}class
Queries{static$queries=[];static$start=0;}function
remember_query($G){if(!Queries::$start)Queries::$start=microtime(true);Queries::$queries[]=(driver()->delimiter!=';'?$G:(preg_match('~;$~',$G)?"DELIMITER ;;\n$G;\nDELIMITER ":$G).";");}function
queries($G){remember_query($G);return
connection()->query($G);}function
apply_queries($G,array$U,$Gd='Adminer\table'){foreach($U
as$S){if(!queries("$G ".$Gd($S)))return
false;}return
true;}function
queries_redirect($Vg,$th,$Fk){$uk=implode("\n",Queries::$queries);$pn=format_time(Queries::$start);return
query_redirect($uk,$Vg,$th,$Fk,false,!$Fk,$pn);}function
format_time($P){return
sprintf('%.3f s',max(0,microtime(true)-$P));}function
relative_uri($jo=''){return
preg_replace_callback('~^[^?]*~',function($A){return
str_replace(":","%3A",$A[0]);},preg_replace('~^[^?]*/([^?]*)~','\1',($jo?:$_SERVER["REQUEST_URI"])));}function
remove_from_uri($sj=""){return
substr(preg_replace("~(?<=[?&])($sj".(SID?"":"|".session_name()).")=[^&]*&~",'',relative_uri()."&"),0,-1);}function
get_files($B,$Ac=false){$ge=$_FILES[$B];if(!$ge)return
null;foreach($ge
as$x=>$X)$ge[$x]=(array)$X;$I=[];foreach($ge["error"]as$x=>$m){if($m)return$m;$p=$ge["name"][$x];$xn=$ge["tmp_name"][$x];$ac=file_get_contents($Ac&&preg_match('~\.gz$~',$p)?"compress.zlib://$xn":$xn);if($Ac){$P=substr($ac,0,3);if(function_exists("iconv")&&preg_match("~^\xFE\xFF|^\xFF\xFE~",$P))$ac=iconv("utf-16","utf-8",$ac);elseif($P=="\xEF\xBB\xBF")$ac=substr($ac,3);}$I[]=[$p,$ac];}return$I;}function
get_file($x,$Ac=false,$Ic=""){$je=get_files($x,$Ac);if(!is_array($je))return$je;$I='';foreach($je
as$ge){$ac=$ge[1];$I
.=$ac;if($Ic)$I
.=(preg_match("($Ic\\s*\$)",$ac)?"":$Ic)."\n\n";}return$I;}function
upload_error($m){$lh=($m==UPLOAD_ERR_INI_SIZE?ini_get("upload_max_filesize"):0);return($m?'Unable to upload a file.'.($lh?" ".sprintf('Maximum allowed file size is %sB.',$lh):""):'File does not exist.');}function
is_utf8($X){return(preg_match('~~u',$X)&&!preg_match('~[\0-\x8\xB\xC\xE-\x1F]~',$X));}function
utf8_length($X){return
strlen(preg_replace('~[\x80-\xBF]~','',$X));}function
format_number($X){preg_match('~^#+([^#0]+)(?:(#+)\1)?(#*0)$~u','#,##0',$A);$bm=strlen($A[3]);$I=number_format($X,0,".","");$I=preg_replace('~\B(?=(\d{'.(strlen($A[2])?:$bm).'})*\d{'.$bm.'}$)~',$A[1],$I);return
strtr($I,preg_split('~~u','0123456789',-1,PREG_SPLIT_NO_EMPTY));}function
format_status(array$T,$x){$X=idx($T,$x,'?');if(!is_numeric($X))return
h($X);if($X<0)return'?';$Aa=($x=="Rows"&&(JUSH=="sqlite"||$T["Engine"]==(JUSH=="pgsql"?"table":"InnoDB")));$X=in_array($x,["Data_length","Index_length","Data_free"])?adminer()->formatSizeValue($X):format_number($X);return($Aa?"~ ":"").$X;}function
friendly_url($X){return
preg_replace('~\W~i','-',$X);}function
table_status1($S,$Yd=false){$I=table_status($S,$Yd);return($I?reset($I):["Name"=>$S]);}function
column_foreign_keys($S){$I=[];foreach(adminer()->foreignKeys($S)as$q){foreach($q["source"]as$X)$I[$X][]=$q;}return$I;}function
fields_from_edit(){$I=[];foreach((array)$_POST["field_keys"]as$x=>$X){if($X!=""){$X=bracket_escape($X);$_POST["function"][$X]=$_POST["field_funs"][$x];$_POST["fields"][$X]=$_POST["field_vals"][$x];}}foreach((array)$_POST["fields"]as$x=>$X){$B=bracket_escape($x,true);$I[$B]=["field"=>$B,"full_type"=>"","type"=>"","privileges"=>["insert"=>1,"update"=>1,"where"=>1,"order"=>1],"null"=>true,"auto_increment"=>($B==driver()->primary),];}return$I;}function
dump_headers($wf,$Nh=false){$I=adminer()->dumpHeaders($wf,$Nh);$mj=$_POST["output"];if($mj!="text"||$I=="tar"){$Pb=($mj!="text"&&$mj!="file"&&preg_match('~^[0-9a-z]+$~',$mj)?".$mj":"");header("Content-Disposition: attachment; filename=".adminer()->dumpFilename($wf).".$I$Pb");}session_write_close();if(!ob_get_level())ob_start(null,4096);ob_flush();flush();return$I;}function
dump_csv(array$J){$On=$_POST["format"]=="tsv";foreach($J
as$x=>$X){if(preg_match('~["\n]|^0[^.]|\.\d*0$|'.($On?'\t':'[,;]|^$').'~',$X))$J[$x]='"'.str_replace('"','""',$X).'"';}echo
implode(($_POST["format"]=="csv"?",":($On?"\t":";")),$J)."\r\n";}function
parse_csv($pc,$Gl){$I=[];preg_match_all('~(?>"[^"]*"|[^"\r\n]+)+~',$pc,$bh);foreach($bh[0]as$J){preg_match_all("~((?>\"[^\"]*\")+|[^$Gl]*)$Gl~",$J.$Gl,$ch);$I[]=$ch[1];}return$I;}function
csv_value($X){return(preg_match('~^".*"$~s',$X)?idf_unescape($X):$X);}function
apply_sql_function($r,$d){return($r?($r=="unixepoch"?"DATETIME($d, '$r')":($r=="count distinct"?"COUNT(DISTINCT ":strtoupper("$r("))."$d)"):$d);}function
get_temp_dir(){return
ini_get("upload_tmp_dir")?:sys_get_temp_dir();}function
file_open_lock($p){if(is_link($p))return;$_e=@fopen($p,"c+");if(!$_e)return;@chmod($p,0660);if(!flock($_e,LOCK_EX)){fclose($_e);return;}return$_e;}function
file_write_unlock($_e,$tc){rewind($_e);fwrite($_e,$tc);ftruncate($_e,strlen($tc));file_unlock($_e);}function
file_unlock($_e){flock($_e,LOCK_UN);fclose($_e);}function
first(array$Ea){return
reset($Ea);}function
password_file($i){$p=get_temp_dir()."/adminer.key";if(!$i&&!file_exists($p))return'';$_e=file_open_lock($p);if(!$_e)return'';$I=stream_get_contents($_e);if(!$I){$I=rand_string();file_write_unlock($_e,$I);}else
file_unlock($_e);return$I;}function
rand_string(){return(function_exists('random_bytes')?bin2hex(random_bytes(16)):md5(uniqid(strval(mt_rand()),true)));}function
select_value($X,$_,array$n,$nn,array$Mj=[]){if(is_array($X)){$I="";if(array_filter($X,'is_array')==array_values($X)){$sg=[];foreach($X
as$vo)$sg+=array_fill_keys(array_keys($vo),null);foreach(array_keys($sg)as$pg)$I
.="<th>".h($pg);foreach($X
as$vo){$I
.="<tr>";foreach(array_merge($sg,$vo)as$wo)$I
.="<td>".select_value($wo,$_,$n,$nn,$Mj);}}else{foreach($X
as$pg=>$vo)$I
.="<tr>".($X!=array_values($X)?"<th>".h($pg):"")."<td>".select_value($vo,$_,$n,$nn,$Mj);}return"<table>$I</table>";}if(!$_)$_=adminer()->selectLink($X,$n);if($_===null){if(is_mail($X))$_="mailto:$X";if(is_url($X))$_=$X;}$X=driver()->value($X,$n);$I=adminer()->editVal($X,$n);if($I!==null){if(!is_utf8($I))$I="\0";elseif($nn!=""&&is_shortable($n))$I=shorten_utf8($I,max(0,+$nn),"",$Mj);else$I=highlight_matches($I,$Mj);}return
adminer()->selectVal($I,$_,$n,$X);}function
is_blob(array$n){return
preg_match('~blob|bytea|raw|file'.(JUSH=="mssql"?'|binary|image':'').'~',$n["type"])&&!in_array($n["type"],idx(driver()->structuredTypes(),'User types',[]));}function
is_identity_always(array$n){return$n["auto_increment"]&&(JUSH=="mssql"||$n["default"]=="GENERATED ALWAYS AS IDENTITY");}function
is_mail($rd){$Ha='[-a-z0-9!#$%&\'*+/=?^_`{|}~]';$bd='[a-z0-9]([-a-z0-9]{0,61}[a-z0-9])';$Lj="$Ha+(\\.$Ha+)*@($bd?\\.)+$bd";return
is_string($rd)&&preg_match("(^$Lj(,\\s*$Lj)*\$)i",$rd);}function
is_url($R){$bd='[a-z0-9]([-a-z0-9]{0,61}[a-z0-9])';return
preg_match("~^((https?):)?//($bd?\\.)+$bd(:\\d+)?(/\\S*)?(\\?\\S*)?(#\\S*)?\$~iD",$R);}function
is_ipv6($na){$Oe='[\da-f]{1,4}';$dg='\d{1,3}(\.\d{1,3}){3}';return
preg_match("~^(($Oe:){7}$Oe|($Oe:){6}$dg|(($Oe:)*$Oe)?::(($Oe:)*($Oe|$dg))?)$~iD",$na);}function
is_shortable(array$n){return!preg_match('~'.number_type().'|date|time|year~',$n["type"]);}function
url_host($rf){return(strpos($rf,":")!==false?"[$rf]":$rf);}function
server_parts(array$Fj){return["scheme"=>(string)$Fj["scheme"],"host"=>(string)$Fj["host"],"port"=>(string)$Fj["port"],"socket"=>(string)$Fj["socket"],"path"=>(string)$Fj["path"],];}function
parse_server($N){if($N=="")return
server_parts([]);if($N[0]==":"&&!is_ipv6($N)){$Uk=substr($N,1);if(preg_match('~^\d+$~D',$Uk))return
server_parts(["port"=>$Uk]);return(preg_match('~^/[-\w.:/]*$~D',$Uk)?server_parts(["socket"=>$Uk]):null);}$rl="";if(preg_match('~^([-+.\w]+)://~',$N,$A)){$rl=strtolower($A[1]);$N=substr($N,strlen($A[0]));}if(preg_match('~^\[(.+)](:(\d+))?(/[-\w./]*)?$~D',$N,$A))return(is_ipv6($A[1])?server_parts(["scheme"=>$rl,"host"=>$A[1],"port"=>$A[3],"path"=>$A[4]]):null);if(is_ipv6($N))return
server_parts(["scheme"=>$rl,"host"=>$N]);if(preg_match('~^(/[-\w./]*)(:(\d+))?$~D',$N,$A))return
server_parts(["scheme"=>$rl,"host"=>$A[1],"port"=>$A[3]]);return(preg_match('~^([-\w.]*)(:(\d+))?(/[-\w./]*)?$~D',$N,$A)?server_parts(["scheme"=>$rl,"host"=>$A[1],"port"=>$A[3],"path"=>$A[4]]):null);}function
count_rows($S,array$Z,$fg,array$Oe){$G=" FROM ".table($S).($Z?" WHERE ".implode(" AND ",$Z):"");return($fg&&(JUSH=="sql"||count($Oe)==1)?"SELECT COUNT(DISTINCT ".implode(", ",$Oe).")$G":"SELECT COUNT(*)".($fg?" FROM (SELECT 1$G GROUP BY ".implode(", ",$Oe).") x":$G));}function
slow_query($G){$dm=driver()->slowQuery($G,adminer()->queryTimeout());ob_flush();flush();return@get_key_vals(($dm?:$G),null,false);}function
get_token(){$Ck=rand_string();return
bin2hex($Ck^"$_SESSION[token]").":$Ck";}function
verify_token(){list($yn,$Ck)=explode(":",$_POST["token"]);$wl=$_SESSION["token"];return
is_string($wl)&&strlen($Ck)==strlen($wl)&&bin2hex($Ck^$wl)===$yn&&in_array($_SERVER["HTTP_SEC_FETCH_SITE"],["","same-origin"]);}function
compress_alphabet(){return
strtr(implode(range('"','~')),"'\\","!\n");}function
decompress_string($R,$Pc=""){$ya=array_flip(str_split(compress_alphabet()));$y=strlen($R);$zo=($y?13*($y-1)/2-$ya[$R[0]]:0);$Xa="";$Uk=0;$Vk=0;for($s=1;$s<$y;$s+=2){$Uk=($Uk<<13)+$ya[$R[$s]]*93+$ya[$R[$s+1]];$Vk+=13;while($Vk>=8&&$zo>=8){$Vk-=8;$zo-=8;$Xa
.=chr($Uk>>$Vk);$Uk&=(1<<$Vk)-1;}}if($Xa=="")return"";if($Pc!=""&&function_exists('inflate_init'))return
inflate_add(inflate_init(ZLIB_ENCODING_RAW,['dictionary'=>$Pc]),$Xa,ZLIB_FINISH);return($Pc==""&&function_exists('gzinflate')?gzinflate($Xa):inflate($Xa,$Pc));}function
inflate($Xa,$Pc=""){$Kg=[3,4,5,6,7,8,9,10,11,13,15,17,19,23,27,31,35,43,51,59,67,83,99,115,131,163,195,227,258];$Lg=[0,0,0,0,0,0,0,0,1,1,1,1,2,2,2,2,3,3,3,3,4,4,4,4,5,5,5,5,0];$Tc=[1,2,3,4,5,7,9,13,17,25,33,49,65,97,129,193,257,385,513,769,1025,1537,2049,3073,4097,6145,8193,12289,16385,24577];$Vc=[0,0,0,0,1,1,2,2,3,3,4,4,5,5,6,6,7,7,8,8,9,9,10,10,11,11,12,12,13,13];$I=$Pc;$F=0;do{$le=inflate_bits($Xa,$F,1);$V=inflate_bits($Xa,$F,2);if(!$V){$F=($F+7)&~7;$y=inflate_bits($Xa,$F,16);$F+=16;$I
.=substr($Xa,$F>>3,$y);$F+=$y<<3;}else{if($V==1){$Tg=array_merge(array_fill(0,144,8),array_fill(0,112,9),array_fill(0,24,7),array_fill(0,8,8));$Wc=array_fill(0,30,5);}else{$Sg=inflate_bits($Xa,$F,5)+257;$Uc=inflate_bits($Xa,$F,5)+1;$C=[16,17,18,0,8,7,9,6,10,5,11,4,12,3,13,2,14,1,15];$_h=array_fill(0,19,0);$zh=inflate_bits($Xa,$F,4)+4;for($s=0;$s<$zh;$s++)$_h[$C[$s]]=inflate_bits($Xa,$F,3);$Ah=inflate_table($_h);$Mg=[];while(count($Mg)<$Sg+$Uc){$Km=inflate_symbol($Xa,$F,$Ah);if($Km==16)$Mg=array_merge($Mg,array_fill(0,inflate_bits($Xa,$F,2)+3,end($Mg)));elseif($Km==17)$Mg=array_merge($Mg,array_fill(0,inflate_bits($Xa,$F,3)+3,0));elseif($Km==18)$Mg=array_merge($Mg,array_fill(0,inflate_bits($Xa,$F,7)+11,0));else$Mg[]=$Km;}$Tg=array_slice($Mg,0,$Sg);$Wc=array_slice($Mg,$Sg);}$Ug=inflate_table($Tg);$Yc=inflate_table($Wc);while(($Km=inflate_symbol($Xa,$F,$Ug))!=256){if($Km<256)$I
.=chr($Km);else{$y=$Kg[$Km-257]+inflate_bits($Xa,$F,$Lg[$Km-257]);$Xc=inflate_symbol($Xa,$F,$Yc);$_i=strlen($I)-$Tc[$Xc]-inflate_bits($Xa,$F,$Vc[$Xc]);for($s=0;$s<$y;$s++)$I
.=$I[$_i+$s];}}}}while(!$le);return($Pc==""?$I:substr($I,strlen($Pc)));}function
inflate_bits($Xa,&$F,$ic){$I=0;for($s=0;$s<$ic;$s++){$I+=((ord($Xa[$F>>3])>>($F&7))&1)<<$s;$F++;}return$I;}function
inflate_table(array$Mg){$S=[];$Db=0;for($Ya=1;$Ya<=max($Mg);$Ya++){foreach($Mg
as$Km=>$y){if($y==$Ya){$S[$Ya][$Db]=$Km;$Db++;}}$Db<<=1;}return$S;}function
inflate_symbol($Xa,&$F,array$S){$Db=0;$Ya=0;do{$Db=($Db<<1)+inflate_bits($Xa,$F,1);$Ya++;}while(!isset($S[$Ya][$Db]));return$S[$Ya][$Db];}function
script($im,$Bn="\n"){return"<script".nonce().">$im</script>$Bn";}function
script_src($ko,$Ec=false){return"<script src='".h($ko)."'".nonce().($Ec?" defer":"")."></script>\n";}function
nonce(){return' nonce="'.get_nonce().'"';}function
on($Hd,$Xe,$Ba=null){$Da=[];foreach(array_slice(func_get_args(),2)as$X)$Da[]=json_encode($X,JSON_UNESCAPED_UNICODE);return" data-on$Hd='".str_replace(['&','<',"'"],['&amp;','&lt;','&#039;'],"$Xe(".implode(", ",$Da).")")."'";}function
input_hidden($B,$Y=""){return"<input type='hidden' name='".h($B)."' value='".h($Y)."'>\n";}function
input_token(){return
input_hidden("token",get_token());}function
target_blank(){return' target="_blank" rel="noreferrer noopener"';}function
h($R){return
str_replace(['&','<','"',"'","\0"],['&amp;','&lt;','&quot;','&#039;','&#0;'],$R);}function
nl_br($R){return
str_replace("\n","<br>",$R);}function
checkbox($B,$Y,$ub,$wg="",$c="",$_b="",$Ag=""){$I="<input type='checkbox' name='".h($B)."' value='".h($Y)."'".($ub?" checked":"").($wg==""&&$_b?" class='$_b'":"").($Ag?" aria-labelledby='$Ag'":"").$c.">";return($wg!=""?"<label".($_b?" class='$_b'":"").">$I".h($wg)."</label>":$I);}function
optionlist($Ui,$Cl=null,$oo=false){$I="";foreach($Ui
as$pg=>$vo){$Wi=[$pg=>$vo];if(is_array($vo)){$I
.='<optgroup label="'.h($pg).'">';$Wi=$vo;}foreach($Wi
as$x=>$X)$I
.='<option'.($oo||is_string($x)?' value="'.h($x).'"':'').($Cl!==null&&($oo||is_string($x)?(string)$x:$X)===$Cl?' selected':'').'>'.h($X);if(is_array($vo))$I
.='</optgroup>';}return$I;}function
group_system(array$Wh,$ql=false){$I=[];$Lm=[];foreach($Wh
as$B){if($ql?driver()->isSystem(DB,$B):driver()->isSystem($B))$Lm[]=$B;else$I[]=$B;}if($Lm)$I[sprintf('System%s','')]=$Lm;return$I;}function
html_select($B,array$Ui,$Y="",$c="",$Ag=""){static$wg=0;$zg="";if(!$Ag&&substr($Ui[""],0,1)=="("){$wg++;$Ag="label-$wg";$zg="<option value='' id='$Ag'>".h($Ui[""]);unset($Ui[""]);}return"<select name='".h($B)."'".($Ag?" aria-labelledby='$Ag'":"")."$c>".$zg.optionlist($Ui,$Y)."</select>";}function
html_radios($B,array$Ui,$Y="",$Gl=""){$I="";foreach($Ui
as$x=>$X)$I
.="<label><input type='radio' name='".h($B)."' value='".h($x)."'".($x==$Y?" checked":"").">".h($X)."</label>$Gl";return$I;}function
confirm($th=""){return
on('click','confirmClick',$th?:'Are you sure?');}function
print_fieldset($t,$Jg,$Go=false){echo"<fieldset><legend id='legend-$t'>","<a href='#fieldset-$t' class='toggle'>$Jg</a>","</legend>","<div id='fieldset-$t'".($Go?"":" class='hidden'").">\n";}function
bold($Za,$_b=""){return($Za?" class='active $_b'":($_b?" class='$_b'":""));}function
js_escape($R){return
str_replace("<","\\x3C",addcslashes($R,"\r\n'\\"));}function
js_escape_re($R){return
addcslashes(preg_quote($R,"/"),"\r\n");}function
pagination_href($D){return
remove_from_uri("page|next").($D?"&page=$D".($_GET["next"]!=""?"&next=".url_escape($_GET["next"]):""):"");}function
pagination($D,$qc){return" ".($D==$qc?($D?"<b>".($D+1)."</b>":$D+1):'<a href="'.h(pagination_href($D)).'">'.($D+1)."</a>");}function
hidden_fields(array$nk,array$Af=[],$ck=''){$I=false;foreach($nk
as$x=>$X){if(!in_array($x,$Af)){if(is_array($X))hidden_fields($X,[],$x);else{$I=true;echo
input_hidden(($ck?$ck."[$x]":$x),$X);}}}return$I;}function
hidden_fields_get(){echo(sid()?input_hidden(session_name(),session_id()):''),($_GET["ext"]?input_hidden("ext",$_GET["ext"]):""),(isset($_GET[DRIVER])?input_hidden(DRIVER,SERVER):""),input_hidden("username",$_GET["username"]);}function
on_upload_progress(&$io){$io=(ini_bool("session.upload_progress.enabled")&&ini_get("session.upload_progress.name")?rand_string():"");return($io?on('submit','uploadProgress',ME."upload=$io",SESSION_NAME."=$io"):"");}function
file_input($c,$Uk=""){$fh="max_file_uploads";$gh=ini_get($fh);$lh="upload_max_filesize";$mh=ini_bytes($lh);$Yj=ini_bytes("post_max_size");if($Yj&&$Yj<$mh){$lh="post_max_size";$mh=$Yj;}$nh=ini_get($lh);return(ini_bool("file_uploads")?"<input type='file'$c".on('change','fileChange',(int)$gh,sprintf('Increase %s.',"$fh = $gh"),$mh,sprintf('Increase %s.',"$lh = $nh")).">$Uk":'File uploads are disabled.');}function
enum_input($V,$c,array$n,$Y,$ud=""){preg_match_all("~".driver()->enumLength."~",$n["length"],$bh);$ck=($n["type"]=="enum"?"val-":"");$ub=(is_array($Y)?in_array("null",$Y):$Y===null);$I=($n["null"]&&$ck?"<label><input type='$V'$c value='null'".($ub?" checked":"")."><i>$ud</i></label>":"");foreach($bh[0]as$X){$X=stripcslashes(idf_unescape($X));$ub=(is_array($Y)?in_array($ck.$X,$Y):$Y===$X);$I
.=" <label><input type='$V'$c value='".h($ck.$X)."'".($ub?' checked':'').'>'.h(adminer()->editVal($X,$n)).'</label>';}return$I;}function
input(array$n,$Y,$r,$Oa=false,$fo=false,$Ag=""){$B=h(bracket_escape($n["field"]));echo"<td class='function'>";$Ad=driver()->enumLength($n);if($Ad){$n["type"]="enum";$n["length"]=$Ad;}$Ui=($n["type"]=="enum"||$n["type"]=="set");if(is_array($Y)&&!$r&&!$Ui)$r="json";$mg=($r=="json"||preg_match('~^jsonb?$~',$n["full_type"]));if($mg&&$Y!=''&&(JUSH!="pgsql"||$n["type"]!="json")&&(is_array($Y)||!$_POST["save"])){$qe=JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE;$Y=(is_array($Y)?json_encode($Y,$qe):json_encode_exact(json_decode_exact($Y),$qe));}$Tk=($fo&&is_identity_always($n));if($Tk&&!$_POST["save"])$r=null;$Ie=(isset($_GET["select"])||$Tk?["orig"=>'original']:[])+adminer()->editFunctions($n);$c=" name='fields[$B]".($Ui?"[]":"")."'".($Oa?" autofocus":"");$_g=($Ag?" aria-labelledby='$Ag'":"");if(!$Ui)$c
.=$_g;echo
driver()->unconvertFunction($n)." ";$S=$_GET["edit"]?:$_GET["select"];if($n["type"]=="enum")echo
h($Ie[""])."<td>".adminer()->editInput($S,$n,$c,$Y);else{$Ze=(in_array($r,$Ie)||isset($Ie[$r]));$me=0;foreach($Ie
as$x=>$X){if($x===""||!$X)break;$me++;}echo(count($Ie)>1?"<select name='function[$B]'$_g".on('change','functionChange').on_help_value('^SQL$').">".optionlist($Ie,$r===null||$Ze?$r:"")."</select>":h(reset($Ie)))."<td".($me&&count($Ie)>1?on('input','skipOriginal',$me):"").">";$Tf=adminer()->editInput($S,$n,$c,$Y);if($Tf!="")echo$Tf;elseif(preg_match('~bool~',$n["type"]))echo"<input type='hidden'$c value='0'>"."<input type='checkbox'".(preg_match('~^(1|t|true|y|yes|on)$~i',$Y)?" checked":"")."$c value='1'>";elseif($n["type"]=="set")echo
enum_input("checkbox",$c,$n,(is_string($Y)?explode(",",$Y):$Y));elseif(is_blob($n)&&ini_bool("file_uploads"))echo"<input type='file' name='fields-$B'$_g>";elseif($mg)echo"<textarea$c cols='50' rows='12' class='jush-json'>\n".h($Y).'</textarea>';elseif(($ln=preg_match('~text|lob|memo~i',$n["type"]))||preg_match("~\n~",$Y)){if($ln&&JUSH!="sqlite")$c
.=" cols='50' rows='12'";else{$K=min(12,substr_count($Y,"\n")+1);$c
.=" cols='30' rows='$K'";}echo"<textarea$c>\n".h($Y).'</textarea>';}else{$Tn=driver()->types();$Rn=$Tn[$n["type"]];$Ea=preg_match('~\[]~',$n["full_type"]);if($Ea)$oh=0;elseif(preg_match('~date|time|year~',$n["type"])){$bk=($n["length"]==""&&JUSH=="pgsql"?6:$n["length"]);$Ae=(preg_match('~time~',$n["type"])&&preg_match('~^[1-9]\d*$~',$bk)?$bk+1:0);$oh=($Rn?$Rn+$Ae:0);}elseif(!preg_match('~int|vector~',$n["type"])&&preg_match('~^(\d+)(,(\d+))?$~',$n["length"],$A))$oh=(preg_match("~binary~",$n["type"])?2:1)*$A[1]+($A[3]?1:0)+($A[2]&&!$n["unsigned"]?1:0);else$oh=($Rn?$Rn+($n["unsigned"]?0:1):0);echo"<input".((!$Ze||$r==="")&&preg_match('~^'.int_type().'$~',$n["type"])&&!$Ea?" type='number'":"")." value='".h($Y)."'".($oh?" data-maxlength='$oh'":"").(preg_match('~char|binary~',$n["type"])&&$oh>20?" size='".($oh>99?60:40)."'":"")."$c>";}echo
adminer()->editHint($S,$n,$Y),(count($Ie)>1?script("fire(qs('select', qsl('td').previousSibling), 'change');",""):"");}}function
process_input(array$n){$u=bracket_escape($n["field"]);$r=idx($_POST["function"],$u);if($r=="orig")return(preg_match('~^CURRENT_TIMESTAMP~i',$n["on_update"])?idf_escape($n["field"]):false);if($r=="NULL")return"NULL";if(is_blob($n)&&ini_bool("file_uploads")){$ge=get_file("fields-$u");if(!is_string($ge))return
false;return(JUSH=="sql"?"_binary".q($ge):driver()->quoteBinary($ge));}$Y=idx($_POST["fields"],$u);if($Y===null){if(!isset($_FILES["fields"]["name"][$u]))return
false;$Y="";}if($n["type"]=="enum"||driver()->enumLength($n)){$Y=idx($Y,0);if($Y=="orig"||!$Y)return
false;if($Y=="null")return"NULL";$Y=substr($Y,4);}if($n["auto_increment"]&&$Y=="")return
null;if($n["type"]=="set")$Y=implode(",",(array)$Y);if($r=="json"){$Y=json_decode($Y);if(!is_array($Y)&&!is_object($Y))return
false;return$Y;}return
adminer()->processInput($n,$Y,$r);}function
jump_input(){$Bg=['select'=>'select','insert'=>'insert','search'=>(support("table")?'Search data in tables':''),'schema'=>'Schema','database'=>'Database',];$I="<span id='jump'><input type='search' form='jump-form' name='filter' value='".h($_GET["filter"])."'"." placeholder='".'Search'."' aria-label='".'Search'."' autocomplete='off' autocapitalize='off'"." role='combobox' aria-expanded='false' aria-autocomplete='list' aria-controls='jump-list'".on('input','jumpInput').on('keydown','jumpKeydown');foreach($Bg
as$x=>$X)$I
.=($X!=""?" data-$x='".h($X)."'":"");return"$I><input type='submit' form='jump-form' value='".'Search'."' class='hidden'></span> ";}function
search_tables($G,$Mi=""){$_GET["where"]=[["op"=>$Mi,"val"=>$G]];$Fl="<ul>\n";foreach(table_status('',true)as$S=>$T){$B=adminer()->tableName($T);if(isset($T["Engine"])&&$B!=""&&(!$_POST["tables"]||in_array($S,$_POST["tables"]))){$H=connection()->query("SELECT".limit("1 FROM ".table($S)," WHERE ".implode(" AND ",adminer()->selectSearchProcess(fields($S),[],$T)),1));if(!$H||$H->fetch_row()){$jk="<a href='".h(ME."select=".url_escape($S)."&where[0][op]=".url_escape($_GET["where"][0]["op"])."&where[0][val]=".url_escape($_GET["where"][0]["val"]))."'>$B</a>";echo"$Fl<li>".($H?$jk:"<p class='error'>$jk: ".adminer()->error())."\n";$Fl="";}}}echo($Fl?"<p class='message'>".'No tables.':"</ul>")."\n";}function
on_help($ln,$am=0){return
on('mouseover','helpMouseover',$ln,$am).on('mouseout','helpMouseout');}function
on_help_value($Mk="",$Sk=""){return
on('mouseover','helpValueMouseover',$Mk,$Sk).on('mouseout','helpMouseout');}function
edit_form($S,array$o,$J,$fo,$m='',$G='',$pn=''){$Tm=adminer()->tableName(table_status1($S,true));page_header(($fo?'Edit':'Insert'),$m,["select"=>[$S,$Tm]],$Tm);adminer()->editRowPrint($S,$o,$J,$fo,$G,$pn);if($J===false){echo"<p class='error'>".'No rows.'."\n";return;}echo"<form method='post' enctype='multipart/form-data' id='form'>\n";$pd=false;$No=($fo&&!isset($_GET["select"])?where_columns($o):[]);$dc=(count($No)!=count($o));if(!$dc)$No=[];if(!$o)echo"<p class='error'>".'You have no privileges to update this table.'."\n";else{echo"<table class='layout nowrap'".on('keydown','editingKeydown').">\n";$Oa=!$_POST;$s=0;foreach($o
as$B=>$n){$wg="label-field-".($s++);echo"<tr".($No[$B]?on('change','whereChange'):"")."><th id='$wg'>".adminer()->fieldName($n);$l=idx($_GET["set"],bracket_escape($B));if($l===null){$l=$n["default"];if($n["type"]=="bit"&&preg_match("~^b'([01]*)'\$~",$l,$Ok))$l=$Ok[1];if(JUSH=="sql"&&preg_match('~binary~',$n["type"]))$l=bin2hex($l);}$Y=($J!==null?($n["type"]=="set"&&is_array($J[$B])?implode(",",$J[$B]):(is_bool($J[$B])?+$J[$B]:$J[$B])):(!$fo&&$n["auto_increment"]?"":(isset($_GET["select"])?false:$l)));if(!$_POST["save"]&&is_string($Y))$Y=adminer()->editVal($Y,$n);if(($fo&&!isset($n["privileges"]["update"]))||$n["generated"])echo"<td class='function'><td>".($J===null&&$n["generated"]&&is_string($Y)?"<code class='sql jush-".JUSH."'>".h($Y)."</code>":select_value($Y,'',$n,null));else{$pd=true;$r=($_POST["save"]?idx($_POST["function"],bracket_escape($B),""):($fo&&preg_match('~^CURRENT_TIMESTAMP~i',$n["on_update"])?"now":($Y===false?null:($Y!==null?'':'NULL'))));if(!$_POST&&!$fo&&$Y==$n["default"]&&($n["default_sql"]||preg_match('~^[\w.]+\(~',$Y)))$r="SQL";if(preg_match("~time~",$n["type"])&&preg_match('~^CURRENT_TIMESTAMP~i',$Y)){$Y="";$r=(in_array("now",adminer()->editFunctions($n))?"now":"current_timestamp");}if(preg_match("~date~",$n["type"])&&preg_match('~^CURRENT_DATE~i',$Y)){$Y="";$r=(in_array("now",adminer()->editFunctions($n))?"now":"current_date");}if($n["type"]=="uuid"&&$Y=="uuid()"){$Y="";$r="uuid";}if($Oa!==false)$Oa=($n["auto_increment"]||$r=="now"||$r=="uuid"?null:true);input($n,$Y,$r,$Oa,$fo,$wg);if($Oa)$Oa=false;}}if(driver()->primary!=""&&!fields($S))echo"<tr>"."<th><input name='field_keys[]'".on('input','fieldChange').">"."<td class='function'>".html_select("field_funs[]",adminer()->editFunctions(["null"=>isset($_GET["select"])]))."<td><input name='field_vals[]'>";echo"</table>\n";}echo"<p>\n";if($pd){echo"<input type='submit' value='".'Save'."'>\n";if(!isset($_GET["select"])&&$dc){$Qc=($No&&($m!=""||adminer()->error!="")?" disabled":"");echo"<input type='submit' name='insert' value='".($fo?'Save and continue editing':'Save and insert next')."' title='Ctrl+Shift+Enter'$Qc".($fo?on('click','ajaxForm','Saving…'):"").">\n";}}echo($fo?"<input type='submit' name='delete' value='".'Delete'."'".confirm().">\n":"");if(isset($_GET["select"]))hidden_fields(["check"=>(array)$_POST["check"],"clone"=>$_POST["clone"],"all"=>$_POST["all"]]);echo
input_hidden("referer",(isset($_POST["referer"])?$_POST["referer"]:$_SERVER["HTTP_REFERER"])),input_hidden("save",1),input_token(),"</form>\n";}function
repeat_pattern($Lj,$y){return
str_repeat("$Lj{0,65535}",$y/65535)."$Lj{0,".($y%65535)."}";}function
shorten_utf8($R,$y=80,$Fm="",array$Mj=[]){if(!preg_match("(^(".repeat_pattern("[\t\r\n -\x{10FFFF}]",$y).")($)?)u",$R,$A))preg_match("(^(".repeat_pattern("[\t\r\n -~]",$y).")($)?)",$R,$A);$y=strlen(isset($A[2])?$A[1]:preg_replace('~\n[^\n]*\z~',"\n",$A[1]));return
highlight_matches($R,$Mj,$y).$Fm.(isset($A[2])?"":"<i>…</i>");}function
highlight_matches($R,array$Mj,$y=null){if($y===null)$y=strlen($R);$I="";$F=0;if($Mj&&@preg_match_all("((?|".implode("|",$Mj)."))su",$R,$bh,PREG_OFFSET_CAPTURE)){foreach($bh[0]as$A){list($ln,$P)=$A;if($ln!=""&&$P<$y){$wd=min($P+strlen($ln),$y);$I
.=h(substr($R,$F,$P-$F))."<mark>".h(substr($R,$P,$wd-$P))."</mark>";$F=$wd;}}}return$I.h(substr($R,$F,$y-$F));}function
icon($uf,$B,$tf,$sn,$c=""){return"<button ".($B?"type='submit' name='$B'":"draggable='true' tabindex='-1'")." title='".h($sn)."' class='icon icon-$uf".($B?"":" jsonly")."'$c><span>$tf</span></button>";}function
copy_icon(){$hc='Copy';return"<a href='' class='jsonly icon-copy' title='$hc'><span>$hc</span></a>";}if(isset($_GET["file"])){if($_SERVER["HTTP_IF_MODIFIED_SINCE"]){header("HTTP/1.1 304 Not Modified");exit;}header("Expires: ".gmdate("D, d M Y H:i:s",time()+365*24*60*60)." GMT");header("Last-Modified: ".gmdate("D, d M Y H:i:s")." GMT");header("Cache-Control: immutable");ini_set("zlib.output_compression",'1');if($_GET["file"]=="default.css"){header("Content-Type: text/css; charset=utf-8");echo
decompress_string('!c,GViDp5/g%ep~AEOy$i:}]J]**rSogx(XrKKR@%:>!T"d:"RBCp5$7~ydI8dK/(w=5Q9eZ>v=cyi?,E<bn?JUn[VW9Q)ljh#JbanVQaGce
%W0rW!T%9S.2b0rVLW_:Swm8Q4kBHdMZ]%;}cz2zlGp*"V&Vg$KSV=loS)WTa*y/)A993@0`.jTvvoJC>^U+;6cPFd`5?"U~);ldC$*f_]t0I?lxT$Y[Gq!2Z9)`wR^sq
_mlz*Y*@`1#n:|Cxp])~-99)WKVe&ON7YNmF_3VbcpwR)bFw2
Ogo>NHoY5dN)
{"Gp*]t;>K>0L(n%^aAfN$/Kk]oJvVrv4j%g=L`Ak1ZJ4[f$XUREe>>hFOe3>ce%Q_>#mR3&sh:(bPpGS[zsk;."J;eBnc}J$fT.u0__^NT:rN+>^&(;}^qHfD9?vbF0^h,/OQ|gG[HjmF&qBEM:8POvU."0UA$rQuFE-hnJX=ka&j7>LI+^L]hL1q+bxgeDY#.J[M@_uomP&@qRS=}b$vxgMKZuZ[r-ki}"h7NQcxf2)J,4p4$
5#$aay"Qg3/Fsg?8!O.cXW"0RY#B!KvVB:y0B>SG))}S#vwlw6wLp<iF,+x/5-1p<DMs%I#
&>~r]#BJ)iPxX0Z%)f6*;_=NBEWhC`*h[.Tj)>#%_x"8w^1aNR2ti"
2j97bx8Klh1X)`NoFX6=O?LS_;cVaiVzo!pLnB<fcB"7aEIV7Q3Oi5g@OoPaQ]s,N3X|[5D[GZ2Z;O<~FtO`H=Wn.X/<[@fPNNAG_hP#%M6s/[/9s?@%NO8]AORbWuywULW-Qk.<]<Q44`efjLO2hY1"6F<m%7,m!U<=?:`dg70IhYm^+BL.yGh/7Pwql&V+5t*
nF)-G4$S!;({
xj-qB=FeU(GHpj0+uk(K-%"!?u{"zg5<VhU?y&f-8UihU6vZ.WRn|PmnBcdN.h9v,/-?IDPwCLH%ovxQV"7);3~<(^ca?VK,RrK=KWmewr#Y
d,(#BtoA
x^ynqX9oI[E/`<8a<.f"h%Qs8@I==uT0!B8GwZ_g3.fCSiuyDvrrvczIH*bki7Jn*hFn6B<fp6bdrZr&XhV4&j&FkF(s:fEXx9(QqP2N/jm[93knCfl6&pGTA`w2/.,;0#^>:Ac!sZYF2j1,l72YBf#P;M!u7dop>R&%E
d+u%!A}fedkW/#%H$&I/KZaI7S~-njMVI7}PrG&U2.U!Z-O#%6Z]b6u?h
L9*G=f;.+."rt!8[gI[D;-xq//rO-^wmqx~=/Jm&PT:lA$}9JO(`u
$e#*+wa
u0-X{:K0_;WO5fnR@I
6D@6JBA3K;6iby(|^ua]dMo@jK)h[NWYp^^e&/1y,njZ2:9nqK/[2k4TWS5Y>i&aP:;JBU8,,,hy7PoQ[EGk)*yv:)?w[Q70WI"-$CO[NU+mf6b2BR#(h^/0c72IZ3wgiC.V&5/--!jc7_BN&jb9Kd;{"m0e4XO1OO?$?Inv9f"oN"ARB[wVp`
Uk?%>a1VUap4U<M(WuB/6d_fNL(2_EVNp?@lR;+51q7gadeQ,r?XcmqZT<`,Nr.f[uz$YlR%~HB8OYc?-*YQc<:!9]P:o.5rU&:YN1SIw/A63`1=}hQWXgK?;%Drq]3*%XTs?*3>Mp{q;UqbF9?b
GvF;hi6/U=+f_xjh
1-?#Nm/$-E*TQh8C.NI.K=7@j#v:~XFNw,WyNfF(4kGsTNZ5LZaVu3Y+@Ofp`WIET8#/}CP$Sh6!B5s%8I;m|XqkZW]G6e1v:o|xiFlTwXeO8f1Pd<R9nwhEWs*gfZfc:Km#?*U1=H*VGTy(`)97leA=.#H=X&|oRaABCB34E]v#B/|kIY(5{ERo4Hgx(&V?d(6Hn8!lD!U@E
{[ZB&OlN^[mOA1ts0g)WSY;@tYH<8ICaY<HfaqtGzH"C]!HNI&w350b8:Emvv[RWY?5,NK$p|
{8m;AFKZxgAu36y$`5q$C4A.*M0lA"Np(%WRUD02IlAbH83*(fn&fpW-V@CO!)6[(Ixqz9GMkVF([5D>O3e>lPs_BC0QNo]%o.&i*5Vd}-Lox^gXc&@t<m$$jr5_(E9>(.d,CqY_^XQD9YF3.szutTUySPX;|%*&0D~y0k6igmX;#
5V~.CJ)K0?m!!.x&qt4,qetI$5#]
RbcDJR7?[zauG~=A<g-C6["*<wKn!IRxEuUNxE=q=9EZw3_W>y6Q;~Dn-lXNdXn)IW(YY8(O9Ob%@ytY6@T>uL"B
QW*XQL<A?[@T)":5YOeSH5JC"d=Sc22dcI3Nf+_!1Hn:|QPIjpfk#&60@o,8H)J9L5]4kQ5
r9oT5QRFqU&mLUyF]x(Bk/WS)P}W?O:70YB0cVN03<I5YmsTgE?>MU(Uw1"-k/$_IjGnZEA!U*HNgJ!mrr6,)U&C?XXAj!sN*n[_*xI/_BZn+nb3#W4r/lv1&ZkqA.5+xJAJmnd>ayfR$N{[kZ;,3XPsL`6SZ2vRqgRHw&(/~f-7`@Zq6#}!.gyZ1a%]&J9#b-)93Cd;f3pq
]<_Ij`r#,xlm2N*TYqdJ`5P~1$EP@%(AlTTrvD`M?Te=]KA1Pr?J5W2_kOL6._e7@n``f=Jhm]6E4{_GUN^v?wR%l,?4_Ac7,6kH9=e8-]/.&]grkpJ{E)hPm`qRsNaZK"mpFBV-4lS^)4W7x!8htQ#Q_-!Z=?KT:0X{X,m}=lHWdgSVR!Ly3b9EFZbI:PilQ~Q#mlFlZ4EU[(B/XG>iloFEL)s]k!;[:1.~YwDX:%<GP5`HuJB7Z
2Thb3V>$HdccF8OZ!E!-;A=|Tvx|v3^3)j*r(w*?iIyQPy/5Q,s[Hlibp,f"P#f5<6Ad5[388{K1,r&re`niu"X["hvP<j4Mp:DSq*C_Vv,Z*5dRStFb8W-;aIHV*5C+,$ETBEx?K=F?a3;zFMTzB=ODZwS&j#w+Ki>8#7o#%A[}!B`}li7"K,.iQcUxOsm
_{:p/%`&a(1%$4gAH*6y.Q?#f=i+fks)snz)SmkYn[tMD7BWiUSHvmUhFDcqiTU*
r`Gs#v=MZ^:7Hs/cq@9w<M.t%rp]9W(56p#t/nSz&xr,]p>n0Q}_uJg
Ko$V;tUZGci<c@/y`naXuI5yIY$EI[zv8gu80
dN#7)btFaK[;
,iy2mO[T7xP+K_Hri2nOflylv[rgtNZGI6yRq6qxaNiQp5;X.[eBg@Yn-@&K6RJ@aHAzP~K%LwDmneyBxQ59;Dyzv<t?eGudxcxaJYnUgMkWv}#PL6,jm|FXbmR{JE-%)IBE2)@)qFKY_GnOf,P`o43SBeaT4AV&r07HPapSairdHEhRy}!p5^#Fx3cJocdtXuqr7rx^5jo`]Xr>9ctuM)XXVvg^y$cXM~P"v{="m*n4IY*#yhf2d[Z>G5!s;!68_f;bj2emQU$YQ3/bkD&c,{d".vKTGvxr0*EX9z<3knGvy
*+-XfVM,Osg4GL`uHvh/R60g(H:G=BPR)$+@=rZHP}_-+6@4AS3*)SaDKAuRz(O(IcpVJWjjtPKduot+Z>d:^!f2&=Wx??0Iq{GH_@+c>4S;
m,YYWBRSg
e>nl[F,.VtBx[T5A6]r0xnmBWqAxsSFt0,WNA-.z&uZau7ssXl;7FqnuxA~V0H?x4]>/t@t63WI>*N`)CVxX:r<:-21!6W9A(h;(d`S-46kmw/*<yLJ=SlEVZ$ruK3I(qJlP*eaYOlW:,^gHj!=w-C5=uf(u8h7;#ho"hlR1O.%X.RhY(fl/]G6%+1X$S<Z=rUkKq
N>{SH%(tG3LG`V)#,(VT7i2.ODMp"s4tQO,.fWDkGCq0dtli3NrgL#}U=/FXH0/CoXgE6cGEg[)SmU[@)Pv#-)oVwC]C"a",38cxEZP
)7a>7M<$6HO
fx_gt0~bnsT)`stou`p!=kJBD_&MZ6XOcp-7H98E^p`82$Y2cIAcReosBu`G!m85z5J^Yb9kk)Hilx{Bup>fU_3uY6.j!6B?~Aa4%1w,VD2K})4FLspiCrE/aNhC~?k;hnJ,p_@AWS7pvMP>:XWcIsGuR_Dah+.e4ZkFf`*jq7n>?t"%[i0u<jNs@(0fp3Qef=#,11M4Y+tVllG/ev(Chc4od=Ovh+<p/i:t+`W1$P{=Z"yw>C
_rw@2+Bv+])dJSEN>;uf$h<vV1Oa2Hn.8Rg7ceV+xDm^b1HU2iKXly5Pq}8M%-?mMN3GpC<*>P0Tljmw/xe:/8$}n{s&B,:lbWlF3W[A5=cztE>Bf=cg!/N}?tq5j|y8ELN0tdp@HTqI^@w#).u9HEd4oe^j3(5OjTDDaFt8_w(>t
>jvv9rMUy55d>[]Ah?Sa&+uOal*on%[@_nj|85)OC*WaGF"cNUSCXgk",{0>r*4_
iB?t.W]a[vE5DI?86.h^Ct_$f3:R{t(DRGi=@ATgxe&95i$F)iWN<PnX?lKP#x!8AlZI<n`t$*bO?i5dpLL3!ehjZv*B
my=nU=u-,!XQ2sRcf+c#m;:o3:ZG-,>a*$EA`*(5;~ExV~gmFO$)sbkMLLl#f/.!!:&VS69OB<y"N0O)gOokJQKUoc_SMr5nlnOBH6=;LS/0BWggN,00G]wML|.Qq{KTVA?aq1o37KaL4[Xx=4Gze2#|i8+eVe#u*n%q3tgxl.<NB<+1n7_Fn1Sqnzeb=m[,gn&$xrNPH|oVk"Wqm?oXFOW"S+qrejC0?v+df"2hu4DqXtI{sI2%kO&tg%&wNxwD"Wo)*M_]JmvJ]`CndAy%^xnPanyylt^S)t.S7AL[]9o{fdX(QV2rfUUv>EmXKl4Qy>E:mP?ht4m@kOvy>zQ/+qnoN3]1x#(3*w`<ZKBB,%t-ZvQ<:6E"b!xqkHmPkwUV819[v8kog
hHQ=%(uIb/d.2NXTKz(P=p#0B[itWHTMV+K|
|wFeVDQlbHh:T)f*
]qb$!scH
bOx:vYB
1
m
`1@QISgDbl50+d@FP:PV5@u4XB6M2c~8Dudv!-=?@>~0C<!
&2+m{IfYz"ZXY5/
Gjz?>#r_-6xLbWhPsZ_y{3T"N(y%fKB[+7HY&"B');}elseif($_GET["file"]=="dark.css"){header("Content-Type: text/css; charset=utf-8");echo
decompress_string('&Osc+6/V>fj0U7wCm#g/qp1FAN4;YwKd:b(D3l.s2"&AUxY?COPq]x]GKUUfMY;#dS$d{)OQ8>xYO>v#l-kqv[p0]?3^wZ`Pz.n9XV0NvqOKWrnsG7u:9JRL#2R<10`I=a2w_r/kS+DJLZ#GXTBgVq_j14R4kNe_gt"V}7lI?K,$=!lNy2
Z
%U+WW6;F#qkb6DIxHyB+UE;Nxog+b83J,Oen<FgoAm#R6%!6eESi<gD"B=u#DM1qjP8"oc-3Wy2e];!;hux~4TMR)Y>wWioZi-A"1S?Vg%*"ZY91Rr^tn=M!.gVXCXD;cwA]KIkaw}.<fsiT/uj8A)7V7BS/$dZ0+8hDS4gbGpt@8y.nD.g`OwdBpRtG.C59umw?K0M)#<?p[mp`7,lX(S:``:Y>vZ]48|-=y@eELsT<p.M

{oZ$?D6W9cAf~,DC]W1hoCBFZ"$,Muk<T_@Uvx+3h_?<)roDu>SBGOAeFFXD[VVZ_&d>Q5p(Jx.)r6k4`<3-GMEDJ
lE5C&:Kh^+mDQ<@-HaYZv]52n@dU)hdB*@Mfj(Pa%,pbdwz(F#a0E1$kvM>J(ON
Fu@]nLoZrX)2[u@5+e:>X/r=D7onmm:5+<*_1t8.OD!:+>Y3!N#2.SG7qfZC{.[7cJPmPd>tqkz1@UnH$.r;uNOUAj3c!+MR%HPX{bM;n+fc.(?odHoExy4Z^0"Q4:!yHxS54b9,*uzu$S4=),_S<!=M_R@>As6iva:Gk:fWY-bwFN_2jU%12?)vjjjIt2gRq[^T(pbfrL]R%RY#JInR(o56Tis[;*ik:2+Jegsv`ux;
V<s#B+qSSn2.YANt,jun;R9@f@>`x,seB1AXMhv?y
LXebeh5qf"
`<3E}Zz!V7eL+glDP@
StngVV9<`[s+[u*<r2ma_|0vO8@Ir0gXi+nmx+^SI)14Y9kFk*9|P2]1M(9edYX/eiEN<oVFR;syo/#7x$kOVy@:G4aD9mQ$.273g$.P-vI,GW!}BhMf1NVgrQ-1^>SgIuNV');}elseif($_GET["file"]=="functions.js"){header("Content-Type: text/javascript; charset=utf-8");echo
decompress_string(')`KbOh%Z51pK,ikTs?)"H;VD+4~+w<V,nH-t:Xqt5am3Hj}C4/q"mHf-35{ApvDW!sLlp,f$^fGl[yQ@rHBY4"
cAp~SC"P^{s!jP?egjW+GFGccZDwgk^NxzEU]lu*?LXyIz/tGFUV0@?fR
_lET6#l|j^a4KGsNkPG{k0RJ5yH*BQm)QbH?PhH4+Kj*9&McZ?:i1:0kfU0y6|7S&0T[&-d
ALJD&-nM3VsxghbQ=*Qw]PLG@f#aBjn(h`
o,8wN$(JDy@7!gE2y.pgcEdp$EjCM]ut~K<.q-.E--[<ridTV[ZH&d(1C,sW,k:U)Tp`]wb;z4}:&Y?O.dsE5%c/"b#y*0j9QS:urN4/F
tDV
`?&aig!n]_lxf"Soq
u@5YZX;@bQvDjHj=taXf1SRuHU&3O`eL`&5gJZZt4dADoa{^SElI%1qgvN+w?v5pHH@08[+A1Dn-&H?IqS]kikY13B,67W/jgU.4vi)F$?5Xar;)pvHhfht@OV(e$W-l]?N/Bb
x`v2h"`a%ug2/oD~h,TPGu3`K_4;L.y[(fjihuf0kPjRA-c`Tpugi>h+x_JXneMYMzgEM>cWH!q`v9G`tVjxN]sQOs#v.Q9uT_J
KS3(hj@fUaHI+d$$]EgPNagOOz"<l30k8YpOpF7Hc&,L-#Ro;A)s$&)_HF?LAUtv$Y#bu0J"/hS)"xD6EtwMtBruV`jGV[(`KVnro[,Y>j8We*V74--q#$S{
vc^Ra"i)#n#/
F#K18xgQW0EWDh@p(Sm<H}nZ+ia8#YY@s5!U5bWS,WW+txTL_Ihr7zp+E<^ircEU_-*/s
8P.Yl)19<<r,g~)m&|O.Mr#?VPX;_ZB]Re1AEC_Tt4D%$*)lX8AWO{`d>U_6Q(T;dNk!*pnv)vQ,U*^{[bV?"GcTkcVqP*
0/nfj7]UJe*PNA^3$`_Kg<((~Z0C*OpD"`k.t"]LwxS@-Zvy1C)G]S!
.T}I#5w%z#R,4amb>P1]0V)iC+#f~&|7_O.JEMvDjm%6cxu,mC
P+y}xIvmM#Wu7%!n3Z#@FeTWJpKp0c8OkBr@n]^M%_$*"bynJ>brad*r<&Ga$gfl%n(Afh-T8ynWLfbz0h
UB5N|d9JE0i^K>8EkKO_na$/1li9ta/$D5"3&dpswP:M.]HTzcnvAc/SXx+0hv%#%p,%WVUi_KC<#61RvX}0AdF,OVcT{lJ)%S4:Kv_
g(/$xqd%{IzT1V-0e.Kr}7cQ)O%7-VrUp]}-/#j)}a*D*3?KqF/7xy{1P#K+~;T<~o6,U"Hr[MS>q1i$@M2^KdA;D0%>$P6!%o145!Vv@3EKKd}$?n{>6[4ythmM?,":j1B&wFq#j
mP"J~:?WmTxjHmQ4E%5U_SF4c1oSW:[!`lH,0JgEF1GlPyvLLc=S!T%iDn/1{mwcv30_rx
!OgKB<8a&k_:3b5)5170h%=.MM)G:)+;i[FBg2kmgAE{<q9s)tH1yF&NA+sTq+iA=y[Q+o7g/OEV6V]6pOZ[0EAV]8h@qw9w
c2|TQ"%i50~BJQ5

9Yvl*+5hQsSo.Mr$y?_3[.T,1H8Vg*w;Y:<Dy[nsuVi-$-H<S2d6Uj2.Lgt?cA,ix]j7W?*CQ*$[ne!9H{"FxcHtQ`m+H*:8[(ku(yLP&Fmbf`dt-Ww?I{QICt.8cAZ<g(lxcTH.i[r0yYF?Q?L+<*$cDaN&(g75JZVkm(lH"}bCV9N_y([iL")L-RCV^$a0h[5H5d!e:<yk"ALSudyL+w>Q?K4F/aYA5`BJ@(plfJT@F1y2U
F>.Z(tKA%4"t8xY6AWkV$>"coz6I(kOZvg*mBw[Ikl<
Rb?WR`0o;nkAEAV
el^fK5*cJAf{"`)]oF
&7;Hqj"9SwM&Wxd!|hZlZ
>F0cODBRtN,$!<X(>Olq#:~A#5vt^LvlO6o-&vu6]V{)#oVwa$x@EBb?kfXQHyMJ_GB1L%IjGOEAj3m:LF"Zx%Fytk:"I,-rqmHUz.UJjeK+J"miI?h1O-+MIex>gJLrh?{5Qq{FZu(g&d7^kU6ym;P[cu2&:x=+!!MQ^1,o;[e7<iPbo3a4X9_+W,,"$nw;!a/2|_^p~sd5-j(S5,/yA22@MEpZv]Y7F<xsW_%=3x2Ph3V(m%yHb!TH<<}%pG=b#[~0C@;2+IyTu7DHkU!,C29BO7^,4R3.@X9A<FSo$Gtck3}BDxA?ACHx"C+_Oj7#GsaWe5j<RO7?F`wyDlib)]+&KUdj?ZMDrgg"|@#%"3>XrqK/sOwsn"oO>+WM?"!8@t)/)OKe/=SKuTJ[T:^t^.PQl[-<E*zyF*|PzUy6d10VyO}8C2rNIXVdPI
G%WSP(=vaZvdPE!T[~e[sy)-1YX)yhuh5%*)@Gej:%fsJ9)H:|gh5BrrK8C}r50@:ZFMm,J"v:<F`]WG#G"(u|YHXU8d0r:zY_0l5n`aF6C7t3S!TPf8Jephq@O>Vqi5I]+?L0!F_HHV<"8^JXOM[4"sMd_rZigL"lT+UcWSs-<m[4"y6afMMPG,">xNj"1awF3(:(Z>m3YDJRem"QjB6>
qt=iSqo>r0L]PIYd3w5_-2SOqq<e{dCW27;L
jvoRl%*nhtn:XOiF-3(@rhB~c$i$lEeVi5N]ASr137C~3>U;9de-?sPvRO8m!lYKU/"u.EcB2yS(()dN#e%4e^OY$@w]%Fq}T:hnFE[>^ELLty)0I&)&NTO?]"qSvTN/s;Go:p9UOA<v;M<P),aMM+9igy$Iud(SfH5b`5pY!O"#k_Cr7!$M#Y!FLNSx;|C9dZ11Mt#Y5?dOO0Io260^!4x^x`:NdY33o[080VfAp0+^e9nQh8qd;9Ah:SJ]U}%+@|9|=#!:pj$(DRIuIXKvvii4jaz$FaxBBIQJD|VOn`5d@6Uz"t%x,etXXLG(UEfR_snCWKVE6S=sQEJ_K.UuRCsGuo?;Dko;x/3hlTsbS[R3QRfRmwZY8H?^OwN1h^6|
-;@.auq#+IBPxpU$;G*6zHn"KOc9[w"w_>V<vF.G2nf/:Mqt4$>7a(.nC$R
9gHevjmTUX:86?2Vn$1d60)pGUg,aogAC=qVgm3hoaLM%>wmY,ecv&L,]t8eK%e<")f7kgfN:+w]8f8,z*VG~])muV?HJ.Bi/Z5rC<[l!IDQ=fn,YQ/:{Y)NkU2+[@wB6y(
z6|Q~Td-VF{!QC)0L
:e.QKY4Qk2^as]]]VOs$a_7pNGi[*vbT>9S8lLiQTkg42W1?pA`0O5z460
,z)coO>Wk|&|
7s4VV4^>q90,ur0%l[dE4M^f6q6U"F4[LYo3TcwdDil,5MFRX?)w=2DHo-UMT:%
FT>atO
>X+~[CdG_KG4ve4/E*D{fxXcq]FLoM%ZJ3=/oNFF=9<BuXTB5gA*RoFj6x,v%oH@lA@PC7(yvjU#A"Eg[n"dnFNUiqh]`5BT0gg>>efKkx8#Oj^k;}Re?T#eHqh<0jncO!sSqtj
I@Zh^V2b(Xl;rE61bmRs(vXj@+O;Xt#yQ)0%4H))CwYyd09oG*CbpA&?_[[Xg%,iONOL99P/lv-cBBt/<XhX#S)H%UXH
PA<nv
nC`Fo6(Mz,
c=5zmE/on2CC4aJlKD^c
z*phIY8M~>=Jf,TQ+f&+X$wv}o~/pWu
lpnyghM")n3:09$F)%%:sJ1*|-7?;DWRK?J3v
K<fdOfr$m=P&C:kq{!sR2>H88gWw$*q5jGzE5x1Q]RTH/i$81>S3jBGvhDl&
F<bsTBOmwD*|7-7vRgpKb<1,m2HaupU40*d!bkxbwyz!lWj!s{"5nb&B%/vpv-$GXI(B5,OG+w*W(rwlz!,z3pz#fUtWq>z!KGq}QIO<FjjxwF?$,sVaE@n3
@$2hg<Fk{4PFKag1p3{<W%;t{
9!]T<Q21
e~("z%F8<&xn3up:D-bP9*o#n8&]bkIo5BjT]vv<0&eT3/@$Tfs;&+^{-1R!jF&6EN-k
0T)>CVOt3?6t~TFIt1qW0Kn")*uZAd6;xNNC_Dl1Z$I0`jG5}&mlBUVvq&$*vg.r~>T.%ocbe;DZqhr?NnHQWYB)oRp2Iq`Gc&%[(+&#/UJU9[2#ZV2Z4uudsp)"Ne}s>-j5NcPlZp2D*WW0<CV_
x..y&IW,INMI1k1EE9T"tpwtC8+5>CtQK&^KV-3cpE^T5FnC>0
:/=1bp|1K,o1h@rKKCS<h)Ru,5^w7n3ci/u&]]3mf4e_JaPX"%/VgyZP*;7eFf^kt9s#t5bKh%{hEia4<7}YNl;Ul_<ZQJKqu)F4)$?:RTu9/x<hmCx-_/JU+s"@r?-,_GI7f3>"/&A^,*}#1>s!yc8>PiP*TXDZx=up%H2nbv:&gO<^2vWIR)%!1L?/0ALW0/LJ19z=;n?7pAZ8E<~/P`<c])
4fcW4Bxb=XkAnJ*
&-`hV?V8#>NFwi(k8m7=VJn=&K]v+VoL`~[NB{^jc<;nN;+XfH[6XzyC84SRi8W^B54bB2UUr?L(IQ5Uhf[b]:<{_^!1@e3_P
a-
C2;-$k5wpR[]c3<l8#BU"4;-j
]%i#k3}6-B:CCV(BQ#1)X*64>q+_*DtEO?d
&umbG!g7a!&V8vK@N)kkNcTYO(Xcmt&_.WiwWk{U,cg0Vd@)}1W
8DX-pQ2tqiW@#Qx^{$z:jwq;%,y9NfP#qw2`B02%VThi10]c4h/$KyKN,[6f%i>*iru$^JOtRcuC8#,%y98@T*cM)0`#wf.;9_J^W4^3p&8[A6KQ@B*
]d`
SpO;;%ZG=!J!jhq>,xk^~D.^0R2)yp"V$)F^3%SjpXAr4)W58NIPzCsb$RFv/m4$J&RvJ-om(!;#)9xKb#6.8Jc>QVxnq[>7yHVI9V3ieXLBImQ,#?k`O7i&XvoofdMlO!WM5eo<kLnN/a!jo%meq-p-9y5@T^3gI4VD$!jp*YTL.9RkYt1[}*ETJug0O-9nt&OO}Ew@}-UME->&%x%dUs{#,x3ZqbIoxLZ%S6ESfyiJf"]N8D-h,2>H<vpd=V4@z#sHX7/M|vo3n%s$4TuuuCC$}dE=.rQX"RLe[:q[VAF$G,)0q?9K|:mD0f(*zrz)9A$MPZ[:S27:$Q@O%$^*yPw.dQ]7E>
g>0q/hl)?AA
s#"rsq+JD0rnAZj=
#Voa)0C.S;rG]rM>k/@MJ>@8!Or1?[R[/<|tmV#C:!`*QBtNw1U
lD5b.F)4(`H7p:g
@5s"9`gRnnSXGB8!9<HWdhlX/4Wd"r~`
Qkk"J$(GpNfZJ:>k]klu,e`cK@70?]]5Ha3Yh^&yei^S6Vxa^tn5BiyvEq:xt"#
AW)jY`Vs@v9B"iJ.@^$`*j4ZcDu9K7I!Up)oon<Q&Fy62"6`%3i$3?6{5at&XL`]9hDY,;UMEJxy57p:C,xO7WmJ"$ue2Fuw:VK[^8mZ.zR_3r0sw=`e#p64*i5WKnGDXNnx+iDo.Olq]aX5c6$:6<SvB!kZBcGel-T2v?TR"qb3[MU~ZWRZ_rxU!d[HJp[s[W9g?I3*k0]u/"EHief6&&Kbqr
EHVCgm.Rmw;@RK9Z*X2&lRsu-vblv0DZIWD^;[h^5C@yXa)y]AK^
xZu%&5mv]~N($!90<U?3RMhk)Ro{:6j7<4VT5cHfWYBkB!MBc>A`lSZ7=*.C4P6KR`g{n"uPWHy4[SgLXx1elm9N]l<)2@NgFl9=^*[IEs!{5WvRnQV4-[?#9_Vk&f0be(*!i8q-L_k7sdBP;X"=eQp^Vs&f:}v(_fMy;$Z.M!I#)^dbMHX+cH:t$KjC>*kqisSn:l(ZYRV;x]&%!Juv]+8FrE_:9?s#&u#av:0IE43a$OTKbOwFUeQ#0Ho2eV+U>ez$x;>5H*Pi&^+jDumN+wV-Bi`-FvlDO]K#
w$C:o(gh]xgnp<xjYh1h>&g>t_o/iiD%
&#rWwhmoUO[../op)n`.Q[%=&(d%2BI;t#uG2?&6:]gHB)IZU1:PB#,_5<L~%Wb7Pe,o2s/`)idwo,GEc6)HZ(V*kx5s::TJgE^%(>K@"}wfHl@;@vNXFBF9gGDFkEmBY9HfJdX"2mM&
D.H=|7qN`o$n,i(P~rb([Vdi218OZ]b3a99-CBwcsdB$+:f,Fko7.+PNNm+uWg;dV@rb`AIm{R5wW&*whLl+S+-/L^Oe9
W>dpl"|-"SN=">F;.YDQo6`:J$N;M?S^W6M;7+J`/W!GXxBqmO=1??8SN(iZ~qj8yDzRH
Bb[4bdVcSFYD]2_f+`<I8II$kjeM4_7Upr<ug%5HjG()_/1u$,P1fZ[#>ysC@m9^tP/r0w^,#_Y/C(InKPKEpLngPI,`H_Gu"S&czq@[~@0:b(i)3cDS=d"k]aRCBa?#6:k^{a#U^R"HTbog1nF4,+G_Jac^g7ql|K|$RS@:f&<iI%YUwiN43`NBdQ2rg)YtYN0tjAU>P%mds)s2UxD[-&lm]GXG!o&1^=@%n_f/CaL"LUsB9+$i/71C~L}rCR}-U)AT~a%t"yp@|IKfEw(Q"U@<Xm[9v&QLmf+tqj7:f##6ATt,Fi:Z>L^Z"tWC"D9
2Qzxhga,jY^K1P},PoU?7)&]FFlPs"p/9G6?!of-mu2hV""8]w>i|!`=Wn-cclcEMESVP,~L>8X9Bd9eT4ua&a]-GG>)M=qVU:m`}4x-iTKaS&?%!>XNslD6eX90B45kV?*GLBv`:>Y^&hgOUY(4+CK/,0*:l_oa>(cN)C`fxB8o5Uaunw]w.#A2BWB*nD2E@W2[|/53
]!-Nj"^*X@FH#S;ka)fWJ&Q"5lL8!{&vqA(2BMA<5eM$b^jVn^S@$F/[pSqAFeelaJ9y65D{0WjI5|WSA&<|!@Ha#6j&:S;WOU!F0Re%?DQJDNT4x?#yX
/Rv_
ue.ksU#bm&x*<C^X)]N(tYt8/WPR(SC]9hm/C/tV>;khEv/$Ut
FO#Qn!"9
1<
-^9[)^u>xq[XO,f7<qdc+0Z<)oA
D4g4^rvW?e@=c;8D`Lj*G?U/_Gm~K^6{0lSq0*uE^",?DNe#k3Cv3X#{r&41MAxtP(N?KGxNYkXy"mdH"1<Ijc?EDh&ou,G38iG(pv+++tG*niQKvjowb/KdPZTLCB_]$BZjLTh#1g)d+u1FVYC@ZPP3N^lv4K?B@cKX4i%xi3!t(S"oL?Y0@_9c3va>l(hIeM]`t.[X/)9xddm{qm@Z)p7f$*QKd`;TS#doqRwd;FN7-EdhmtMsS60GEjR2VEKE<jg.]{M^@k;S>"8%lLpOMOT?)zHu&1I@t`n2Oaisom7}=oO<vRi6D.b=32,/d-;u!OK3x.wY.VCH)U0.lR!N<b1JE-Z<QfGYj/[/mFTXoax!_(=j+sW7b1_t0F2M):HF>cenwKRx0iIwfo<b`?A-Fj=Nd-Zhg//V_m*)jXxL_3%+<<Ky8zixX^om>OMg&$
UtNaoh,r9T?;Xs<oxKog~WFxhld;*SqSomK7(+7&<wFI?r!2GSvx"f+uL6
("PF9PA`fRCK+,_CEN$:2H9.f;KAk=mAo4yY5~R,,jOx1<.:PbLRTsSX0LJ{eLRd@G#AZoYj70kJA$2r8=tH]bnigwA^GSRIxJKmFE%e-<t.Ot
@Dji-@c+fY)vbDZ1HF+4O
;-Yu!>@9XnCx+>:E_LeeN#Fp5U90!+l&F85S&AHQoPk$>;7a/Vf[lCO1RbA&H5r&,:H.-8.mu1e+<jw,pk,VW14kdhZ5?xl:[;R!>B852[dJ[um[SUt3elvGz,3&1t
bFN%(
qci>!yI[>i&[o)RHr->fqzLB.We7[}9r3~r8nR&zLu6,w,kQXn5d_+>$[
.Ib2pUgo6gJi<2m/Mf*y/8UCn{7V,b^R?.0H_>R(XMvebLmV:f")B{SwX7]ZWAdU-I2tXSBidj&w[`Agk2njP|#IHcZ%:zyU;f(9Ws$|(Y));(+U#j6Fvs
i8DhM(U^xh/EZ@nfyY0s=
/YM#^8*q%ZFDr]`Wweu`o
B]PlgD6=ZZK>eO1-=@qnNozA4
]jWkV3,#H:0m#6
N1(NU.qJ1
8vawLd
?N4yya-`+dAXxYX>L/2#;k9r~)O*J6I-*rJiP:2^Q
pAQZ/"`.Z;vt92B!W9M-;5@-M4jZ}V]o{E}tpGgG1J"ByvJ5W8B1&VHhQ7YeznWw
o%5|i>-[:Af!7k-qI(6&DKEKyTkKMCf/<F9?4$OG
A)ET1Zyu[^N>8c;?mwk]S,v&wUt&WZ+(|9?nA"_ne)CeF1@YEcWK1_T`B!{:@?^][)PIC.0@?PYm|
hBj%gI_(^-!#K//_zk!iAuewMY(n0KF,([eN}aY,TnpFzAVk~MEsJglDWYx*-S]it,_ys9$tLfZ54!oop`XtyHaHGDrb-"Px0qN(lg(W:tV^_f*j{6{;W+@&7t*ozg;:1+/g2!"Aza#[s=xG4w<L,
2({lr1y+KH39<K81k0_8$)HK`Fg8eOk,{9XI`k2jz:|lEBe$lL!9m#%un-e=[VE[Q@CGZkh`mFw3HHr4_@U
]0k"_NLa-eyNV#VH8C6rU(4_,7AynXuMph~q3,kYoXR2v>;oY`:B[7O[[.H[C,e(;FsPB?LPb;McNvA.
_h8Q$D4uU/hT
#6|/_LNj?VsX.0LuEX.(.r%aLl/+[PQrk4o1n0nfMrc%!4%wGDuH0Ml#LZQjRk+,K)Qp]bm>^=D$8R<VD5([QQ_pC+r!`]L@0X$)C.x&<Ic",nsV|4fSwY)&+QAuRCVC[NOvCpfaw2ra+l<[ZX$=_MMUD0JJ{i4Tzt=]!hF7h9vL]IYi!r[;=<<HyYq.*%_d`)tqQn!J5_%Z]<4*O.a,YvQ?[9TO1H/&VJPZ1#3Wmyc*(IAGqfV^O]-/2!hEHZ>yG@yp_t4pT`9`df16}XYm@h1x[my4~*&6Q3vjl&O_.q7E87^s*mgIx^$VM]p*!x%:BmUy%jcnoxEjXw|4+>cN)OBnA_vt3D@dFZ"KxP`R3ieh?rmC][p]%t-LzseskVzh~Uj&_ZRk_lumQ;nYb<Z`!.J9@dn,mGl]y_}`i(P@XB&22ZbM]-{GKx^a$]>&`@Qp6Ezb#G`wGK#i!IJX&-5Z$u2?/xioGv&=-]<j/WjYKAsJbFB@[E+.{JD`R7+`MX9>`>@2hw!8k$M/?ha4.NPIFRCm_e#F$,{Hs7`yF+Do#lcuzw9.tcF^4#=&[fO:9@,Se%=6fMBaZkP<S3}"Ai111N:y)p.dimkhC+s;=e+$ZJ3^XIqw97Jk5TWbey$pF8%2
RQk(F|p[GBa,J-+RcEG^`G3^RO@|AunT2
s`fqOK,S%<H]<tn3c=d:N}[iX0+
PlHfLH;NrJ_w//7H#m"z_bUj=$8gY;"
X)l&7ob{-au<(6s,=8vB^4c):jRo]G#uCa%~MZOsY0#Vbj&pS"^E$eIB`z]DO!c:Yk?M!43#i3&Oct2:L=`cv_pOIY4F#O(5C-BxDRqnsq;/fQc-Q;lZA_kVCsL=;,?fQE1qB{e$]EJX1iva0>G4XAKqJqRFF!0sb7eYky+/F%yNj->ez(o|,44<$Plif*w2d|R>a9-`8=%/g~64/D+2RBog<Sr}s`t{Y~yq2/Q+
Jbb@4y
JOc>
XHFk.,S/KP|<y7=ml.Lh"RxS.+RLK0}@-+.vv+{=ksBauC(P;231t@uIbl_*cY.j:P#-1Y@)Lce:kJ[P/%q_0[D@LIADX?N_{,8$!w`d6&=H(XQP<Ix::R&>~Z96DP42tZoSQlwb1Yltz]yG
FZv!:g?r3@w1f=K4C`**2=1`<ALFA,m`Ul`pSlOF2DqrG:1kW$7_F3+
-S%I`{Ddt=MS9;GR+@)xlwyyTVR?Ymcq-#X(G]e%,cOas<A-%6[Qk*G~EZ%c^8Fun$@?D9i%RSH:"9h8L,Qwe0h?&DHCV_2gJ<P;UQ-5riX0+iX#Wm?O%m=~ZSU|kM..H>*K$I[>J|)M;Uq7KaSlldF89U$>eOmO5Kb.m|e<`sk=b=(eK&.J&zCC-Jl)?hOQ<h-C-D9?`Tr~
|]P^[vJI1U7$h6j%"/d@Qh^&>3@5Ex+6Y:~<%2]MeBy:fG~&13+U=)6bN@a]+=gvS)hH}yx%~N%P#tcM3d|&bdaL8Tp80
L:d"@&Nx}7[uTj=NHJo!^x2/QlNIhrM@OI[(?,G)=XtLk9&.0)^M-x79ymRJ8%
ocU]F0)=R-R>Y05]WhTdeYp6!zUi2f-oSd!4Y-4pD(GXD<EeP!u?J[WsUmF*PjG:x0=X,;kGL;<FfAujY/f~!GLq
$O9&!j7E]?"1?8GT/1nsLxxqlsTh[r1=7t#VyCfT}jIn"Uv:=5KF)X=S4pgFoNd2r>{,5]tC,(3+V$K>NAR7irYwH_Z7H.@yW:_(wmL
C-R][9F!eU)@u:,[60eb(24Q""["w
lSH*OG_&uBOu9H$Xt4XstpCxlbCwWX`eUBz-%T
,L`9nWe#:_msxHp^&fG^8L/5.8W5tUsG*w6`Q_>8,9p?p[O?8i5$"f
2j0D$i>*
Yzf~<t#
3qYqoPvxa4${B,T+;0gW#9:bhl2gd;eh`z!LuG5U)xqP0ERs=nyI+vE%J$Im3O]j7[0u_(Yyl%qHNf5QI{17-f"d7l^$n-Epd]5>xjI;?tNBH]0gQ3a*j/RP%d/MOE-&4L=-4&/{Dx[^jQRswR$oQ1KZ&o7BZ:,1-K-iu!O(^Kud>ouQ4&3:.`VCGU?g[)NjQQ.>u7V+YJLsXYz(lF^q:0v.E^@ksi8O8uK-?"K}p5
!y.@OZ<53sUpw+1$?
y+cuAdAVgd"jBeR2J9-WY4X.eKW62%#@L(@$7mPF?H^IVYk#{99
zRhN+GH#;=4b0][daYf/q<Z:@Y}>4g7Am`>/*KmxZ@~bS_:tdlbf9uF9%9D*!YnqX0
%5@+2K>{W=-zf#UHY+SEQ%nh`#m)A!JqO=PQ`tH+5?5A"L-f#rYXmPliXRe(3gQwK!(GWq!
ZMPF4H.GbIG^)NWK6()H[ChG:(TmuHQM4L[Xmzx
:.swi"e+`s!+WwJr&oragz>I5[:g_m.U2vgF`E>V5k[lvzHa:=Qi5Z>H>pa<HG2U6wG)Tr,mygw4h2Y:kW5eTrV>5>_7=#+dOI=L&h%/[U^FDNv>lYnS?BH5]N6%OaqMn&[NZ@6>cpE`@qhyY1jp?Fmxg73CjSsacMkl@"HM]F+BLno~.Qt>RK0RHa3Ek7TshG)~9u<&D7FaRiZL]p:lc{]:.?8mWrIw]
RN*L)<H$>{T9XLjHyF8XHDWZb#$5j-`VH"g2ZH8Zi+H7+b4h!7.c%-Il4S&"ev]!X5Ig>
sE)i5zmBb<1b&|Xa8pjht>-|E8Ln2=g0<sG>I#1%9nC<9DLa5F=h54nJVGNgq8*z4pWH]@DX"pyS<4.W"kO..79_<qFG8iR<y$:f1Vj<#}7Tw5k6[GXWd`d,yxFO$a/rcQU,.%<<KA,[aBNi9u2VWc/]wmZerOr/[TuZKtFfDtR<x}3<s<Px,?a,Wi!h8v^^!0c/(26m<z#T537)DvE|a
!oUzlVFC/c8FyANLG}:d
K!Y?U-O&)e1sl9!<yS~Y)--[[qF]G_4;-AONus8U{^t*=!,+ap2?pZ"=Q(l8A/wbd*e,>?ZG]*}K!QX;&8.I.yWt~:^JNip*.
sa~hN;t*T(p`6+dZ!JW.zep%^=rs
jPZoex(ws~;O8]40rz*t66(^CSXq6I^+2Ub1_jaS?+Dzc.b}H:@mi,d!qpam2XE!QX5bRjC=c&4AE*@C^Ht<OioV59SO]}tm.Hjp#qO^B_KKav`}bbW$u)G@Pal;z)fZxSXsn]Xzj?xYJ/P4$qG7VsNey$_U+Lfp"XSBqcm.Lv"[e^qOCX,nusIJ
xI^e@7^wbsRni4S"od&@xmy`v8FQR)jp=*6Qm+cgR.z
;5#fk:goB)Y$Wesp}Ez!@OuH(ry8g;sannX?,]"d[NQWk+T@6B0I^Ij[]/~[ZiNlAwUn=eY6;f[EUL:tycLm}dH^TJU,KNgM|Hb)&Tcls-@l
CfcKKNd_J`g+6+e$R)^<I?NU(EP^m8?M)MLo!SIgN91A(Wk(&0X]]_twwl
&A3`kOoc`^ffXKE4]%$bnQ]&Qu8M<q!$#H,8C1a4h[Z^hYGioHP*Y$xGEs@X:0{1RcZ@9Xm]IkdNA2VLTa:[Mm<J=wKV5M7=b
"WD5s9Fr`.>/4
<Rn(y0,A&#UcM,C]Or#D%bLHhu}Hz:d)Ob2Q]QQ_{kFC*N+1t$Sd?"e
N!b??G_L`Xig<Z#:BR6u36X"+T(x@M#O!
m&p3`SG%;UdLPHYH>C<_}s25h*V5
s&HcLO,_nl=.`0

/zfx3Fy)RSkw5h95S/"`1Kk]$BosA1436UNv9F!D.}UBr
m=T!mcfGrP/v9e+GV3N
8%5}S-OpDEyMIPqC^%@itn12m{e<b-qm!m#^G:V;kH,!L.aK6F`[4ernLtKE2B<0oK;YTM1GYP1acP$Ks-flFc1%lqx9nuX{ns$`T|<=EsM>4^r)r}V;BYTx)~-!qR+{p4Lg.uxG[aLZifXv!Ol(b&n|7C;.yr=~,-!,^O+?cNE94R4|@
Xtdms66
g-<|dBORJghg!Qcp6zFBybdI2?]D:Tfnj,w*
*<OY#qKf6drW&)`%oNskA,v7+w,4TS$oPeaQ{W8y8
aH)V-wa!QX"XiEG+5]
fkT.BxFu,%;.bSO@I(&rDf6N]xqf<3.fv{4e:6L!PSWU>=YGF.g~Zi(q]x8zG`sLVtCFT?BDw#3Xga13
uD5?~=6;fyh*3Iko!VGF>9oWT?K(hCpu
m@A!=-Fk@ixkx_AIgij-SXg-)WPIpaPb"iW!]>&f;_J{&/]S+7RNU:"FB`acF46$]RUkfleSL`E`?HSV09cXRUn$b]"Pm6n}i:vMm6cJLpq8Ih3AJBt!0e>!#X7m%pSz,8by;.4#Lo&L4Rap.ZIan#@dPZqXaCiGaK)kv:2&jgnirILgZMa+vDXwSIF#C!`qkUTlQxot;AP0>48lVL*g
JKnod7kobeM:VZq6X4rj&nwIm-;a#Oje,&/:TD+KqmjL(er*N0{8vFVU`/7Z]J8M=v!g[/w_zuirB(I0OO@9D.L<I*%bPF5Va"1)@Q@A2-od3+a=VrQ05cH]C&LByd"aV44f9d0&Np!tJg%uG2}&}-j>7*{=:8~,R34H|94R](Cq{*3Qzy,(r*X^DHQBQv}kDV]K7vS^Rv77rQo/(H>5S(4s)!9V5gZT!e-kUK0egWTb<,V(BZi@
wrjWqPvn-1_RUY/pE]#&
v77R{9?6+Snvl
s]ZPRB]ZI"Il6s)Ha9S"4LX]}qC#S!y"p/@e-#Ap@_2![J-Hr;?E?J[;/nevVJU;QC6re^D.i>SZxa6Zm(GJt,vfsw0M[Y!/1MfAw<HAUAMBkp!"O(_<p+E].9,P"0ljahH52qR.+F%S/1hB>t~pWQimS0}9$&Ht6/c^%-}tHG|tB<KpQTco+0dAo12>moN]H#Ts7!GuWFvGc,.rF6%PKA.NXtKiMx)b$@wl9qlxaP7oeMAnvE)G;J.IZZBgH]K+BQXdO"yZ)-ejD0KA.9aE"mxk^)($|&~v[N%A35Y?QtfeZ->rB={4"#]0#pVZC,ER1@B9._XM`Ij:TK$&4-:qnB[k!&rSGDsu?xd/BEn0jcoq.$;@S]m,U:3@;/.]iM+v]D4
iM->VL6%$y*T9j{]4lanOyhNH*~gQ!)S}v7

j!kAjBi(Q2Z^Y+?#CK
|]4EM6kA83MO1.xMb".Gos&Np0n]$HbVvM7;KUQoHco.>"W.-,HY@&yZ[n@Q<p=awtoloT:xI4wI_dvhz-:%mE_x
m3heMx
_3a]//wHK^Hycy%wWG*pr1|7zl{fJjJSO]49SQ$mc$HCn]L?x#`C.0Oa2C@(-Bs+.*8T^"]u0!0omHCF28XdJ;/8O605YTLr7R(Enku/-viV-Mstn&H_ZG*D{-3Le:I#:y8e%r2L6ny]X3y?iYS%g!
o1y$nY)."Qg:[P3@D4:]m<z!G0r~WpjY"3G>q9C=&FTix_XeD7Sa0}vU
>-Z7Q!>hs(:Ae_]=N%Wf/t_o{]f]5%ULqNrb~[5*Ffr:Npj2.p5L}pr7KwWP_^svU(4GyT.34x989t?ed
C5-DN9]2;m
KILsvbIQ"r*=?;s~VOci++vvuAjU3aVLy*3u`}n{#leF_G[30.YA;L@YR~ZWbjy>+#XbRerofYnTTh<Y3IHW15$oY8xn2((?qoynIqdJ2FcIDUX5UCu0x`/dcI`"5G9zv=ZY,nDEqq4F2Oi^DFew*C$fX!u"@<"h4vl_oQmSsLw}<}kQJ#m.N}SVKVlqj;TiH"^`NW)8Ac*5HWbb[!=ChQT_R>Mm,4Ax]:%p^}m)p_ctF]@FkTMH5Lk*DWcr%#siRG%"U~/TX]d?D-BBbBrh6_2gt`"+HyTQ+j`/R(V>^Z8LT0CXVbl!H6.TrFh}5AYC=#v>DkLf(E6)qv2x:TDHbGrHJAg>Rvj?lLB<Q+3%s+L`Dog%]ED3PGx(v&f7]8Y)%F72r6F"=!c(,dHP5#,jkQH8)j"l7M2,q5VY2C`crq9icLy`g`N-4qAc/^_)1S+[2j).wo?Pl1<AP:HzQV!~La^q"d:=&=^rl,k&Q]Yr2dH]BrU_7z*6w^d1S/]:o,[Db"N[Ze2x
.E=2Q]0:S%O5wU$nxl*?==@Nal;m7i]-$x_"`4og?srwT$#d$ns^?$Jm/y>LUxcJ<[H"Ab@gw?DNQu$_{MO"Qpe^8X9.3l`>kqFeW26fPW5<l*y2{ct!OH6%zE`#6a5*`I1eTZG,60]jXfkq*/;Y~3i
mqI.WK:.;6E`k,l`&QsEmtH=3S<+mKCo0W?>mO,sy]nj9dg(_8T9&X}!S?;wGo]to&w[w
SL,]jx.Jtm2:KoPfvWrDZn")o!]d"^ZpU(hb+$L^="W:9Z>([QJfCx87(_?jT-em&YSw1QJjv=I3}YPfuW<h}.Nj]M=D+<>RJE49~A&+aSAW!]-&ml_r[)-xI%Bhyt0q9t<5(F1Y)1EXt4lj]p(bCA8V;Gf]p(%N0.zC-"qLfp%,HIfn(lN:OPm,c
._LVTfU]43TH?Z@6Qv
+8(3vaqX[LpTAMS*+[Wuw^KQ39fi[jWM,/(G([s+w)GtD$dF@>0bY-JjyO>zE,1DU7WGk[JeA1lDLYcRB$<}Bqctf~VVM$0Jf-#4TMws.neIp61+jUa2;ZE9L+ug<by<<eQ^sq`/o<Kt8#@=4|mUT[sbae[)+6wwVpGbOxg7[m9S]"A$:T6`qptzliKJS+=iYVk$IGx)=-4~Z`sdl=fU=3o:(gdbHb%7RPnGu1BHxzvMl`+p>"Z_^_KOG`^:
hi_Nbu}C9FXp)ae0&UGp5jt6AQk@m<?n<"Tpm[B]$Sg!Thr,|=qSzitkr/P8`f?^I)&A%$>uNc&w1;tbONHB4>.Y4!(`=idf
evR"nRQ4axSNdLa#SL?q!?(F2
0NJ.=eGa7IZ3cq3{C|%fXjk4IbdVr#b}+/THrzVA)y5Eev^k!2&rf"Ow5E)"U[;J?ec*q;I-5xn)FU:qPhJt@.&-@+Spt$9^*/(Q5AB4G=ok&l&reXnsw^rbIdu[G4jtV*Vk%eLL,
+@ik,)[w2ll3B?UxEGHvAs-yjfhMenn[SLblub>V[<yPB3VO3FLk9z8zvj>1#a
!bdBAyV6|9C2-lABFXWwO<PYKY/>(fj!cQJ,4@*f%,^A^gr@w5(4-9y@]UBaxd$IH[{J7^D,{^j6AA2y[K_`Wi#m)wpYx`*k=t&+vV4s~n=]AIn$(,fs&Q&i5f!oN7zrg"yALOa2MN,u,f0K#"}YI@fgU,
/ZsRbHl&us96<R
o`5J[h>_x531:biCc5L`9H@7/CB^,4$"+FVRhU1wK,)dJ;!hWW([:Q~Mc-(N_/W?w=5jML}+A:r09B5E)QV_3w:()pxI=CIHp,%]jfs]ya5>+]ENLp%D:Fx>`c?(a$rE1!a3
r2%qnJ/J9$*zK3ggtqdNF$rt4SBL!,(TO~ubVScLjhccDA(@[7F9]4*Bb.0+`wy.R=Ij4;0H
KWN$cXBO!cYH$-A#]Y0nI&UX
);5mc*;U,2D0-Y
KpNsDEWQe/2q-&>yAZmNY3K.~o{]#V`FQ2yQmPUoVvh2#7(H[=/=mY~ls0o@gHlkluv5Ptqo2OsS)f[Hy-JI[,qOPt0oXM?<":Emgw<Nxt,+NHB7zUrL.0<><o6i`k4,"#kO/5#o?=:-PW:u{2dn._,U.,)dwil9?afs4Xq<|T!LoC=S&n[q&v.+4"LYimRjIYaCuLQ:=Ur(,b^]D6!NJ2nIZf=g])h?2>V]/I<q-hh`F`8.>/0nmvjAl(rbrA^e
yLMb#TElIVW_Z,Ex$SX8CTIMN`QPaKtV0QYXy>$F6.b.W#$WPCN@&^`StY;
,r!_TtAg,.!Wr^t:4|$NP@F>JHeG*@ndTcSOMcu6,&&!m126ZkAb,(C;x.8:+e`0kR3!+<K_YKY9_K-|k]#0;6-U^u1_gV?[#Lt4%Iq-C)x-,EHCX&4p,sLRv2RdpPG6y`;)/EG&6n*{b<wC_%+"yAhs!5E"+:2,%/mxKN
nt5ITo>$GV`(9HYVff)e2g5T%8`RCXi=t.?W{VNOaUCoY*R*O>?2liyc%_,m)*$]NNY2+(R<x=wMF`8&]yGS5
vpE&,9MaLdGw"w_@;Cg9VuLS;[Nj=NCQ$!%)iCUX0-Fbz*]FIbS*h`//u;H(#0Mdi!1"RJ7V4OQJ^Vw*s^3?!
5&^&!/GEE8A!R,<Sm*{Dvv`_R?yn#>=<m(J>=#f-8TgnA*`!bqpf{O-oi#qwC$2)6;Hc+m"l9*#B_Jt>jE`)0W[J,EH3F
BYy;A"jQ"f8"=5p,nK`_T.w-4%~DuS8>l"h+.NQHW=o!|
}0.`@srKf#Xfjocf?A8^=
~(4C.9[C~5rJ7TlR`rRN1_0m-1F(PTgIKQAaPkOXtZCX66C"jy5F]8N9{EOyNd*y,OS#Z[urNt
8r`(]Xa
3<hN-M0Nm9+P"ESy,I=Ogc"!#r5!r^CBRKv%owq.<%F!ngR``4AW:.)4+?UY$73Y4Ba+dL>eaCNxkt
W[Nxe:(kT?Q?C^S)HVz[1LfxKM[1lGa4+m9K:C<cjP{8bfJ/0=vPk=v;BZH]*A}e>!XDKUHh&%gip[42"ln3"DeTc.<#+8jZmAh1nGPT6r%p:pFyE#m-<,ekM]{ju=#:!JkO&psW^vH:6x>Ifc+S_?B->spUT1ZGKv+ath^n&[9i_Gohdy&]fPbyG#v!$vyX%r=[GTG2x>1Q>_>dp[fdbDn_lq&TK(1mw4>(]GzeGPY>fyEx{=o=S$<+[y4RbRnig>wt;[vIYN1"JCPA8e#,B<L6
_c8r.)kl&_lOe&qOZY4.jSPh!2vWv3BpSaes]LR}S)L}fP
xF>G>T?85t8GB.5G8QU)-
*5yp4,oCjg0o0*J_54b3fxBxQcg4ufNxRPCadgTW1m6Q:S%]y0=Ny=@>;sUaN6RKEod28WtoxCzTV[{$q^:u;v0AO[>QYQ+>>LB`ApE/cO
HBJ07#nez#jie)#lJ8]"Ji`xj6wB+!S_qT=$"PyZ_8)|VFlhy8KAg^XADRh[]YElZVXAz&L`');}elseif($_GET["file"]=="jush.js"){header("Content-Type: text/javascript; charset=utf-8");echo
decompress_string('"hk^CG^ZE.5v]nf>]Jce[)I4
vksP"e$sSk._%<(:+l$J@n;gd9=*1
;0,cpiiV]^
gkO1//h0It!.BFd@7w/^+kWb9?hNMRQMN.bo&iSEM2}2i%?W8rOlkwT]kbsGLOzB_[fz%JgXpu"Fn_,RqnWpi]7HD_pQrbYcTt58Bxr]ylV
hw-(HS/8c=Khzj(BVbN<`Mjk:A_ss<!xZW`;k1L1(Ir9KyQg[Shv.upYdnot3mw7&Wp*3y2xmr
uXH.Q[21RT*5I4L_:jMrTfw~)8)?1FmQ
>&tSJ#!e&.hHzCQXaX7vI#z+<jDTt&@Mgw-knFa%K,y1HBJjAkZ,APu!y?)(H2&7vXsuHL3udHxV3GQ$7(r?o/*KBA&Ph3[*O(-OTxVe~OW-vA9w0GQy2>!B[TS<h%gmAt!k&ho*,uynwwD^OHg,6cx;<"y4ypcFr6iF]Fo6zv#7,6[4yt2S=y6Z"a0qxe@M:EG#U1d=OKQu!yWVeEzkiEB_g*3r!%Hax&0)@Ag]MX_eDV~ravc;~JS%CFcU2n0[AT?3sz%xryChU[zTuyB4gUJe=Z$KKH4lEkpR2B-UNE-CO49L~B)d^AD5Np?J<FBT"h)72ujiGBbvVDf`(I.8Y$^0?PdJAdZ:<SGCwj2ANT{QO>-BJ)AJ;tAEA8OQyXpY?,URlSG)"wPU,9Z-.n9`ZWJ&Ycs0ErUs@e%PZMz7JE2>RM_n9H;W
*kk78v!.OiNOnZa&*$0M0jsi)^]_90/qU]x"c0W:mCx~W^R/:fGfnih(U`OuW"M
yoGI`m#&MJ=="M4O_1u@65=vO
H:[cq"EvT:mJ#qO85UHt(4j@xkR()&]!JB4)LBcc]^q`sp1<)l:H9]2}J/_#Tb&Os%<r6ArH4MZ%1mw/]>qAft,aNl(PeH3vZm3dAdpvkpgYQ5Xi
i!u*~I^WOF0rpkQ?QraMYXf;]ktm!RlyWZ6m|g.=`GR<!44I#:0*>[#<p.O?^U.2.9!4D"#7rD%2GMXmMZuk|Ds>ulilzozTJS0FkV::nMhe.<c&#Lv?#w*)x=<unGgQtJBH9`MH4,c$#8l2a_o5&6<wnfr)`Zap7Z<]3tRnIu7jdp31W,_ZjnJ@7P1L;+DGp1Dux2-wzL[XksnVh];"0n)SajnY!W1hwxcKx4eUplEXSe^Pw?hp:bS&3SOb.6?`5cfmnti&J:+u
VXNET7<DiiG`bKyqcX3-F-fC.?C;LTu1bBD2RC`=Zq#dFYudW{j8bj]
s5w:AmoBeR
$Mct12GrWvs7TC+QNf7^_?9??oMyB@6
:t.0*Qfxbc"t%u&L!AXkBa5LmCRhhe1)VSo@K"rT;5%[sL4+F)wV~ohMdk:/e(f[:iPk,qd<xXTOuZf`JP"fk8sfAe9q^eY7Bn@<BvJ)
M-gEy44zCL>Ji""1/.*I!.k*04<ehJLG-MJ:J5c~^35rXz&Z6R>BIt&Fo24q#B`Eqzsv_<A!,;UT>q!)*f*J4,]}vb/R5=y-D#:9d"PDp(UyGA:qY
EeoV:OTm9L0f=#GvD6bsL_4_xFp;uyRky)^"]MkBU1
92|,&09L/@X*hQ
&4G_UJh2PR^U93az]=aPAEjL3e%B>L2xR!3vv9s5B)EcMe
n.dBAXw!Cm^@B7^]$+Fj=nI9r$ltEYzvWx;Pd)>2bqCLII}jl)G<z
^M.QdMg$6V+=(hKdo4WSn],z$<Nb*k),|E*w]RI[q
2e%vQI%M~V)Mp2`Kb)NMX&c:Zrh8NnXkuY
FdVc;m]r`F(itETcAI
5tP<tNqE,e`4=gVa-Nt</`D<D:!L)uQF#e9w,!wUUyqSHc
`5N$MOntFE4?P^BVR1B(.>#0`"n,+.%Sei`9M++2+WX3)n/zj:Z6bZnE)"[:^i`:hX;69v#d%a0c=ub=W_cC2LV9JP(+*!<D@iv?0!=6bE]gUuN$/"qZjrt0K@=O3X
<B>h~e**/4+%*@)_v`>m%h6if)a4C6|()p+E/VAd5RiCZq@hH$d@3lIt]
O`(O@h3cA3t*84yMEbt,<#/fNp;<?PqUKI%X+=PsRRFccl$21e8VQRPex6s<51cVh]djS4Z5q+/@pn?BwQt5b&KE29JsU?ujjsv1A:ZMKv8
,LdF,O~E15:EZ?hrIHgY(C~FC<%tBdWd%L?
zV8WMA4w<]jrnesY;<Ty9oOJoW0!;B5[MD}UjihK:Hc<8yA)"K{?7)Y5q/
Bc
IGnuZ9%"LUZCvt=C/q{>Obz>=6h:Aoc5Z?`E]2oSUMnIMnK^ye7%1Nwdq)oN}.nx;cd+wA:dD9"IaC-%_n:69S]wY5x=P

OpFYK:5.HA]p(ZC
`t>QZv,m#]MML!6-5%C
Gw,HaOELbTDI+o!7jI81Lnhc.PvY+i#C*PIRMF"N
q8$:bxpi=${%5?6j7ofGv(4H;uKErLFVW`%gBadL
,J?k]"YlPWtJ&=dd
7LjBtiCS;Xi/B<tIyrQ#_-ltry^%R"R;d3@&~<W<!xAltT-Qt*!a75rOf4MaI^wmGx72,o7vaZn8AfpHEB&-T4X/y,_>1tuna9nQ4>V2ic"JhB-t&(m1b9^Z_Ag&8C}>`AKl?W;+*!JJqyP/jNj;)?|cs^9o9eRxc-..g`"p!wbs7-!5+l%20No>VG:0Nu~/Mcwk(C$]a3ZV
MNtJo|Gou["tL^Eu2NJAN~MU9{Gzr8Yp&-`!KtcePReoaAY4TaTUBkE]ww"~W^P,%VkxWZt:H8t/5zu>aRA=UWd9N%fUG^iC]>)pVK#NEDFH/,
9p):hxnA?BcLNNl^g?8>%xFV%nkPhxcu<QZy(U:E&6uT}Z0utM~S~lE/.t![=[@DL657<BC:NR*sB9D8y;?Zoz%FaJU>e)(,U7]]-f+YF(b"1XsxM!q>yKLP{isGH]bz!b:t&G+HOym0-,=>s?si|ZQw/T2(JA5^yl`r%EF3?/P5/R{.a,J+3VELK9>:FBb.9DfJiQ6n?cv3@3|SD%T.1`0?`TA8YkWk#7b[jQ^dcZIU}HG_bGn+Z<Z+H>>/):Ivs:qDIgm&`h!tglPb2*Z
=m]g7_cbEL*Q{[=cv&yPE4oA(K1E.C1
vTYTR9uj+0>$?kdj:v;K=MCt4gz@AbP0y*=o=.mAXL*3-4#/B9&Npm8]vv@oCI3wNfX)p?Q%9dSKIyh!Dz%4%TW5H^r,QINgF;l!.i@"MTNTI$-%_R-+#4
eN/B)Gib;p7VBgg0P[IsfUvt5ZiY4M8&@Kb,4tJG.ssW0XaSX`EpUD;++|4YuD76w7kX&/4u,)+r7;EB&%e[>]1zvN%?VbF30?kt`/I~ISL=)$kzK|6iXa"g,s<N$tb.Z_9T`~58QKh`g#UrG`+-x#>b0ZHX#
Xbs")
GH3[!=CE&V)z.6CB*Fu$AB"eVR.Cds1(i$H,"52`3$k[+<;k+T5|MYu"(EJ0<Pv,p8,x

Tj*^*-j-5S;I
^?lv9
%r^np5bd=x
Ig;%]:cH[d/navs/>O$Z
=F^R.fJUS@:<_I:jLg:?pi>+-Y/6IU_HHa]xK(MrksYJ@Tl0~3Q@$#6B:aw41Ev](D/C,@7yoU0iK=r:^RL@]@IN4lYVhqWvc0xV+s
18*Wf3+u9?_z<.=&/"]Jk{%_TGvD=<-fA6NM^51}5U^K_wiXOO.@]DXfvrbpa;U5*`RS&hXIxl8.<hVu35RqTQY~ea8]YJ5F_"AaS.TN<|pbEwbJQbJ~UAbi):=yrsJd_PepVH`UhB+c*t!uu9$:S]+Z#`QP@J4}cEdoS)gw^|J]mZy
&#ugMN0Ncl1@<UIMjcGcsn:;2{k~-9Fp+|.qD<m
7i0+

`79sSx3ka_?2uFJa6yN:CaE3$7W4^]Sw%ZK-*6AdQ_LFF@cN%!!4m>`LLa3rv5,Cu`Z]jgm8-JUP_EQ=l`dl]f-K4,Yb3^kWWr&[bzUmmf.r:*R$(?631e+A+bP{`fRETw-L]Ss/Qv@.iTQZCTEWMaW~1X^n.
3M`!]&y9f`1
2Cr#_=C:1KYjht.U6zSCv0f@y:^4_Pn(6oYW8m62>FGc-Wcqg%x%H%MM4e/h]j[,Q<&Y(|Iy;=:#(9nrxNd3`rl#TfUA?}4SB]Yp"uD3IHKI04bB-6g.1iQ)K(KFr/NI+K)[@OS>L)v]nl+H7[E/rB)8I?MT4:%8ami<l?Dz)TI`az7{C~J$X
04Bt+.y_%l-hDf
MqE1"JW%?XdmPIV_]KMqe2a%@D1#W3u@Zx0Sch#a3rDCzUOi{c`s&NIqMp8D,]0yK$=/FQEWFW+aKjq7TG5<x#n61RG5]NE<BvJXoWgrklwl"u-GStoj`mb.z$SYTyY;
kRC"Y5uJNS3*@6]Kld,;Mri{x&#[o}g{*a)|F_F~K?F?AvU;LRp,e/bs9/V05u^uhdGRJPDywyMEL"TFgOk9OLyL0OVC;L,p:
j;lNp2]Tuj@fpyhuK64rxf!A.IFe->"*u5G-#ls$1w<^y$Um5h.
>7#l9^1k0)TR<@6JZLMqhzb3FGUMT6wob)M
bP@TICr`T[B*X:]"hHit;e4}8jj)FtjT=tad.{+S4pjzT&ITRHO]
Q:@K_J-eI/$a}%-7/=U9$r)yKM/t_9.;&vw/{0cf]f/$ryl9*S~>[OaW?xkV1Ha@f=4V!Q?SBSq;.-@oIA9-HDH;q`/+NU(Ywd|RvE*l%4KIn;!o4>w%.c{d8#b%O&fk|pHOB-BT?HF[coqL/S@bAsFI7B4dO`QWR:$^ZFDAaq!1AQ#btnNdu)huMqT6T*qKDH>K)I,G{Zqs;CD<Zd@O;;RHQy{rG@vw*ou-iMHs"L#S.Wn3q<|0tc9iCb)%7nUBwf:q)VJS.Q<$g,4*LvAaqK`vs:XB>>uh1ZyDRycHQg[6r;%M(C*<GDL3Q5[UW?uED*5w[^Tf[xsABv<UOH"Due`sRxV5)egpaye4uR8iY*8_[vs(@HZK58AnanbEDy+.a+(o(R@[YXO],d[z"L6?7%Vp3`h%jy"tWR|Lr,gxw.}2HU5cyZ7SZ9dM[R!B3:mwe4{K20[>MeZotMix|n3B5uctP)Ts.HuDwfm<$Vdxxg[;~y~mD+{Bu<A:!w3+k`M93J8o!t?]>+&K8SY:y&#UG_}3ni3VhM0xRg42]n3>r"YnUbM5G
{$[I`CDko=ZSZ
f[-s.ye$EO!+t35csewiM
7N%IA%?5`:T%";aqrj>ZsdD0f
OTakLs/e_=nLvysoJwtv_Kz4WAAXg2Ia+f-I%2Q->>XMWT#0XP%MAXAKiW`+uGh:?etBbW@Lb0ay)*|1@Vv5c7LvH.X8cBH)eF;[RrM43C[
st]^>qq5_ZIvz=-gFp
OH(#2s(oT3/<TUfxb..OaJd&FD
nW
^/mR1)c"_Jw*vg$a*Wt>oU9R]2W8UC@7pO#lZ
I&>H2ASl3*Yu/S0|hU9TE3d>t<QeYvVv6[g0wh^xS1l|vvJop*U1jl-:w-pp^trFpbk<mFxJcICBcR`LprsB;Cc[*m3`5&)X8^0@(!qz?F`[tp]|OG=Pg;9tx|LXRRjH*/]e&xE)uRG1][l7xx?%dZO9`Ko}^s5w+tyL)o;kbXu&0
(irnFhUF,]X@J";VZq0#!$_hbO=%uvL_vWuwte7bR-_D0+&&%vw$]fv)sc/HMv6
xaB0!??4LG<dRy.)B|v.y%r+L7Fp9z5WMXxKB?,jdUk+Lo6]+.j1JU_~qMm(Y&#-Z&)-pXlS=Sf{O__L%SW,
~sZb!+>HcI7(#
g",mxnAah@eE%r,V5>nB-5pqh<
@;Xpm8E]V/W^+p7"g(-CP@^9yf]H>LsttWc^E5>l2
U%pGX@q?UMEdr:y%EcW+rb16`E1a*N<]r(CGBy^m<I)^UXYLu9u*WFov,
9g6=
JwUap;Yr]5GA^(P/^Os-iWO]{f*8N?~uObyH[`Z34eA1>R5ebM%S&ZBPCGOnf`gUJom5jmi=-p0N;a^w!+5(<G-UfFa]gW<Wtg+cFX[84]g[njmMB_jdSBz^Myz7tK,f`F]);uN?Gd;o%GK-vN^@7nyN[2Ud+f7#T,X!P5{Iq4aTp,?AFi:@xgIywA9r1>:h2]J;+D"X[_8L?2Gt<LM&cOx]ZNPB[T1Y):Q)Sb1SGgPnJ^2ZN1j@VAvmLz(+&2oKHVVlO%,u#T:6leq*)j9j>cut=Wx2.bqITpz;Z$c^m.XO(uka#%sK7NQ
i9pIX-527s1wrTn9aEPK|dqHNOKvz3]cB/$*kM:Pe2!Z6u`nYJ,gRuL&aAa@NuxxQl
Poa|Z-t!kfL}w3PQS(oODg5JXD&0[}2a7UY*d_%-&K%I#Y,aAtfn9(_ug+rM,Z5!
g7]OKLS;4faY"`89xC^#{vIXtu9M*?:yr?(wXiavL$.;S_N>6+gopcb%QNdxwHXoq-1@Y3VbD/9eg=UYx_m.$lD)ET+!vVy
P28cDCdxC[L71;<*bMtteTlKRiuhfI|c[;k?7]0k=7~ZN
iUJz$s~XC3DSM)<Og^Tqh>5@*h+lZB
S>56KsRR_D]Xl=EHsuTbhS8vr1X6oA`)1=D99CjIB`l*Wk&]<LJkeaSQrGWVYaUDM:0sy6m,E%p$-{%pW$/7:=e;>#3jjWBXG{.fOmcep(wo`Ww7
Ix
,-+ZncQkbZjA>/@W4KK$gO7fEHe)
Oww,gm!WN*d;};DMan3sUt*$krJe"//[bqYYt_I+2uIa?&mnN7XL0nfkZ>C+<bQ%SvZ)D^1;Fyua&.Z
0<}HvSYuI[YCDYi,gJwg)g"S4C}SBJ:vR6$:zb-hsB]R%vr`n3xn?46
XT@X.a$E`[!qcw~5jTfwvBFClJIKX2aoWn4iqiWEMHB=p`_]
iv;]*w:~sqwo#AbT.h[Dm+0uw=Q7FtKdYEVvRf^O.n
7^c#lZTy[`Q4>Gj_$*4Fes~ewSreBdNR4U-dL+Q<YyVkwO[p@o&.3@MXYqZo>fN*|7gEkRhFSiMSsURk*$^slKf$*fR3~rAT!:q^efpirybY3CFBtJyc.G
k:+![^63/]:"
X@RuH^Mt.9{c~Su.H(hW9=O:w,0gExQRm>d;
,~Tu
5]e`Qh`kygAu!${kL0fO$Xn6C7Y.cT<wm
CDzb{mS65(wI5!Mc%L;-)bFww%_+6[9%GV7@]AEAn[h`ZRO=1mUSOK=eBKUW0g%I7vUFAz!wahK_I[oZP=PJ=aXnsAAjWW;5-JA#)mzsA
b%JJ@hJ_B5U4iAy$w.yguWMTq9S5qnUr)tm<DDJ"2q`8i`5K|84uz^vMcby:!Il#wsxpxc6;`h$btu=7.:9Mn+AKoKh)qP@q8XcBus8^O-5Q2Zc>QQ{vwu#5uF7Au&7jv"%^`ME+Z1`WndI<b!t$r`OpV<Ux:J+"w)/yTS-s+.mGf2skH[G(rG)Rs[xiP1}1^BGiMama5Ts:oUF]e,RjfqoT]BvI-Q<8Y^%oM]gDUlu<KGbM!+%:uK,o{-j`pX.TDYQdeNs20Rkf3:b;
Ffx6Tu
"m")rm9q.$ZBsgkoaIB2GQj)dXy3)&;G]at:)n`j}lF1KqRqb0~U<
!kbE|@+MrcjkwpM!k+{A6_b5gsF3b&x?uEr,68SkLY<#kJQtle?e>yV
WT&yDten}i>q*>t<)!6`AQEej8I:uL[65"2jzfTPG
r9L6aps6N<RaPuxL&UnU*D$tpy{qA
?0x/,7W&GF.-j3oaRSi_L9Fu+TbLW4&@ExFd4MlA`X$8X2^4bdc*bhmKHv1Q~25q5xc3j25!S-y1|PJly`#BTBz$/LoGXm[273apS([;HUCNxkZy-B)lN!HeuEXsol<7Y"9pg`yCJlR
x`H?YvgTlBZXrhU"=5gZITo4S<_q_/P5_I13T*}3Lc.1bGJAkc<L)2O3j=47?hieE$UJ"Z1y,Q(]X)6_B#jpUksqXM/xs^pX(t*y|LWnE@rRXG3cB.e^b^LS-]XH
5Pl}$!m|PB8:)hRklXxQN!RYL43VgZjZ!/iU)xs9=-EtIIP@;?7H`_;:)&G[L|;?QV)bW`s%<`,@*H,^U}n;@^[ZW=$)Zwb"xc3Jvlku]Ok{a8^U
aU@f!$ntx?lv?3-($m>Bky6$j`m
6WM14<kK2047!:X7xWdd3(I<(&m*Dk2z)B)Bbn|Zu.@Qsoe5[e32>LY8VvPAYHwnd.Gg,r*2R
fbt=zdqTiO{3{Y_<O(lYA&BMk
]?CbXV&tv_nj^j#GPJql#2{wJz)6]PJBs6&K:q(r|KU21haMQz);Paml$b;
5#WnoO/:-s;0a?L7oDJYuqj;QV%C>Km3d_]YRkX&v?YT?21E^x]uX1GMjP:hRx"uorkuxIH7-4qZui?vo]U*>2c*GO(`D=T[|PiSOogRd9g3q40N*Toc4e-
&(A8ZwiO_PmPIJ*TT!+f6+/Q:$}Qp0Fn[@2T>4-)8T;CrN]97E8UYo{0BWl4$D256`uI:rs@9
Quzi,jBi>oRD.fW>sLlhdd<fJK}LLxc!6s%bsi~-m_A>8@Jub[jU:nD@!``[/WDbv(lH<=&@k:b,]n|l%
_A:3OEn*PlA745.5V0@^=A:)X(_t2u!UxUS4fw573l}nHRe`c3iHa,KIQ7iIkizX{`ZG~k!>o7R$Vvl_?AWEiVY]ja~b"^f9x"R<#v?KA_.T}Yi>QEA0AE~EiKl,Z>fJc#d2RX"<aoEU~-]9SEiY$i&<vJ@)CS5(+;inh,>`rVPI@QYb/*g4c6i59YFd;992D>h)|Mh&e>KNkm^Cf8!xK
t4Nw<XvyMFEj9o#*UFguz<F6).,_t:*k9ooIp=<QUtWU/LNM|OM5c
+6Ut7-9?LA+[]6%(5<Cq`XvAf`"RQkQ5M&HrxkgaH&~Rc!]t^y@w<E47Cb{k;QiO
E`X_g$3<su;;yT.NsH4L.bA3nu[v]gy_&2R%LZdpUQ/+B7QBMP.PfdP$Oj+uaSQj*<Z*(dT.[=/c.fek060h9l[k5<]_smXqLqZ[&}ots`x"d#UU
,fQv9g^w@XSi3ZGY2>X(M%o(19uPoDNHGF.]|Fpfooena?U]s>FH_rwV?[5hTu:7Ep{/1q5b8k5_YdXl*-$annPGh2{CZfdQNw6Zzgs"_Q9^ZU$8:W&(@gZVZMr-w+B`Mul*/WV:>Nz7H@w:jbeY(V@8JMHq18^=8Sc@dt&cC4wO@(wZns.eXvZAL^|:PJrGVV:4@OpV8_JDk+kK$Ww,ba;UMhhiXS~FzfZ)}R<p*hZ3K2@ktO]YbSJ<q,Z<UVDl+HgfjQ7x?xJ)Amvg1hQtviGwmvm7^mndDW{>*OrRjd)H.f%J6<$3=0%5Pw=N&=HR2IRuw^>UybZ2lZFV">Ti;_z&k^q4Wmhx!v8BIWOm&&
rH%&+r3YMK:l=+qb8xMvsjuh`h?oAyXd`Tg#
84iR5=}fepWUn@3,WK)oyP~a:*KTv=n=u`4VzZh,d6J"$6lh.m$X?%ex:jWFJ<bm0Y9jlGc`gJpz&Y4@(0bY&so]05$>sux,gnAi=[3hFFuRU[8<gMN4
0r`8X6[x?WJWoQEEHwISl7OjLFF:W
mXW]yA.1w1M>[L9@DuM"XITvvK2IxYer^*[{bg-L&xh2(ly:u2ArZ
.oCfZ=9A#2:p+o]<!fkhw5m$sw"Tj/nEl/W,YiBGUSZlL<,[P{p4c6Gs,~d7Diw@R?r]>7*y%5wK4l>UQ4#%ba:.=_qTJ-xW<f&g5oZRaT.M7.kv8(nI9avz:Mf+[3kn5b"W@^#kW%U}QTyfE@"t9n1UZfq
kceDjLTMtj"GD`]fl}lc<n5:_z",1nOm]GxR%-uj5#kQs#;KW8w`"Uu%EfTV9c0:[k>W]
5W$D=#8jvc_.`!ou-GdY<<gJ/F_]4"07vSB=3pJh<[iOa{E+Cn[]lGpjtf#7@g<^@[7,O~!q?/Z&rcH`Pck%+5_ny]]&<<[9Ys
7L~o?osg6Dob%4`e3qDyHb$y.Rt5Tcz
agKXtdF19F)>`cn082O.=m!UY-98D`=s$n2Fb3Z1Q
V-EU0jD`QG3((g@0n(/?2>
5]>W6!I"9}f[^(2_:2_en=1G"0T
GGv,ob?cHW0T]ucGs|MEW%;{3g7A]q0.U^q
)8C"/{4+:f;a!8qGYk`pE)4fgAS
56A9J856<s,HX2^H0XhJ`4H];L)E,@[BuUhLCush&7wipvS&jq0m[}j[75Jn]6n-=Jw@y%Dbgz^?OmdSz),wjvX-lIZL$R;!Dm/o-.RQ)k37-?DrnUc^i]hIr6xVfyrWQ?yB!zw.ZvcqD@fv4b57Zu,ju@(<c{9FklR!`CA>ij:=w#%t8z0[R(P[qXY]uZjDnU2.`}I`Mtl;/nmJ&X<gN:E&rF[TCcvk3bDGnAnqkpRlmTqj8Q(w*mn_l?N0e^n]j]uv]04"E7@kiB)+(>2[D!;G*9_h^xq_AL2urPSMc0)oa+
h8SiOj12j@2e}g*&0PiCB(vJ
yVY9O#6-9{Ol-ant^v/7vlFA3Xszhm5BbSGE0aj$UL_#^>n[
g#$L@s[JqmJV)Q,A%GW)haSGd<-6%?E&}y*]ZBpua3:u%HR_GRUw]&G;4>[qgb!B=lu"vf:]/^bGY25y)<dM@_:s},f.F#2R>mjc4/K(<2`n:"oQP%zqUB:<|*1W#J!^|mxou+Oo
(_S[)WBHLp2af0v?ZsC4jH2t#K-:Q|L5.wYna+1HLM^_pm<2h)!D=N;x0DPl<kTwHC%yxNly_D;h2O;z0O]6<"B]:Q_r0oHp1cwEIVRQG{],<uu;5*M?Dx*]cB,1fUmEBP(KAEXFc{vV@gvCTb322iO]X[2o7XCxSiM^).0_mz^iQl67#QevKC[ER)_2
q(g#{lG5XMGBcE?c-XDb"uY=Lpj#P*!p7M"7pOJK]LK2.ZLaT?&/~SiFLUTOY`~*
gF[R)8UMVX9<Q(SCABN7rTSVb[%ma2O^=A8VM1clBZe6V)8YU%d<!5Hll|6Cvh+BoSQGh&ncQ"T/O&xRVT%A[fG+9$&pjFE;-g^[:2Wqm|:EcgUB={4[>nC4
x"b
EO*lvw{=EbrF1HMW5l%c~Z@58cc];TZf"h@;u`N>DL4pefFwJKX$]gj
F(J1Unqa0E/[
_RZz4VmAwX"{LyO?+LsbJF(<M[8f]-a|`]7Rpd9JtRY/]c.D,tB3]K=)sAFK+;ms#V3<K!LSk($MLu]w^#DdFRPo:~i{%.m^H0=MXonWaOchs(`>]CM6mV!>QXD;SdW/QF2A2+/!0_WCepLyK$F7<Qx2cov$rV]H?kY4OoMJ]A`$^Irjb^W[&Kp
(pgac([<).,D,8wOF!$<TD>D:0y-I2xKj*qmX^6m:p3F3]-Bt.Cp>[wk01F?w1-myGUb,uybo#t.MgEOaH7?-eT&cWQJ_f@*f:`:@<kd3q5yjXcOF{E$Idx[avwxm!
Qy_A@2)vJ^zUdH$XwP_&aoBLHRBg/c9CeqYLv.>_:6e"_B"?`Rc:KM3Nq1QPx[Rt90:
pmK<nk6I#4_Hk>7T($&UIFVPt@djPwtade=b@V;p!:7;@w[J!=bocNR0f1!a`X"hAHz7Visy*q/]"nq3jeaAzo1#uT%
:iw^^bWX6B:eWrjf|VcYC-@mhBJK3_fJms^PTlo]vo78;7026pb0PUZ*q4z@Vm+!306vXDCUy.h>jncfo1SF#X-g*ic([ro<E4tuUj6?(WGjbU_=}(s9M.7!-:69q]|a
3x(
;vA([E#gH}V_FA!5v(om)A^}7]#V.rKy`P-MD}89u(<:/aeyJv<l>T=RYK"mCzxE]
*VC&gLun_Bmy(0b(Wj+TBxJEAFm9:r#0F"?8uI(}wrUYW&stilhfZBR.m8u+A4RmtG<6WX+=w{^P)S<h[YaeXLX1dog"uxh@Il.[BGj-4)+FY+fvZ[WGdPj|q~<)>~k*g?2e3YT>/|A{-.t#!TF46;G{cdeu>*s8tV
R459Dy
Cg:9wFwNtcRIXrrcNRpY$o3.TtSVjT9Zv7(BYI[]d"1gJ4O4JEwkFUNqJ
o?cR(LtYAO#@4q>-+^>{BL2
TMLT6*dns,UhdZejcJ;ncuxJ7J"nXBN-UU&|@49@Z:XRbZ+VX59AP@x)M^[bI#ZG?BKFKE,?qnO@aB,vgnx"s
WnYc(,[G*Q5VH;ncw_>5q<k^x]4sKIi+>uJJJrYTSL^O8(3kZ7V"ZrDrI4nAbQ?Cl|bM7.#beJow`OCcN%&U]M:_K+LwOyW4^es,Qkjhg:k[V#9O&-^^
mW&=EiCrj^(13H*@2<r_+R11uw@?.*{9wxn;(4b57*!G@v]o@`B?.pLLZ"#;/`}m@2FC[rH$N9.NyJgKq"Q*Hu$l3v1yQs#c~,&Muh,skPiBuh1(C!Hf9b&KO
E7VL:WJEdTJrUe>JDK@YLa|0
u^y.I2<byTjNL>4G>,RRltMAi:Byx1a-rDLzBDM^m{F*Ewy3l?Mx6LQusA5|
JM<=Vd<M`wX8#y@V+43w2t%6Kbqnm`O8JRQusH_&]!M=OyzkD_EG.F?iF,`utw:naMkW`ef7?M>eJe"_i+Z!_e}*1ji>yV/
KFDLUcXJptF@w<^LzRR.3`(xxb~+UnpXf?BOnUKw/vnghl~5{(sTq:b=O4w[`e(;3jtHFK:ySeDcjUHO#/aZji@MBGLwx
@6qCjN8Vom
ji=.K9_!$^W=>FK"?nbbbl40hbDbsRX=7bP@nx(~UxW"66C_*toXNB*m)DsZVq>v-&47A=I#3jc?X1X?T!oX2r=c(~-6/q&G7xX(:_/,xWQ2=}i<R-4R_iEgk)U+Prw]>|:lklDs8w)9!5nko&s(#W]WnAIKJKHXkumVo!UjsntCWiV1hq(Q):GeF945,^T]t26[f4B3s?EM>Lr(^27pA3u1%!1t
O5hdXEnPKrx[#lEe2jas7LTul^LY<^(ob^,3+j(JM(`u
b[=b;;kIxRQ_1W+X%;nIp:<dNtBfb_(p^@>-hht:1|&)62R7DoGm_>jr1ZAzm69ZFZ")o0>hR<=)B>CirDm*<bvT6Fa.)n,A>R+_4sq|=+/;]|hdu%h"H(rHpuyJl9(Gw3`E/mdto?CEXq[2M0&8H=CP
j/dZE]k4E<fOm+{K1^-,t`7/V[@8bH!3Z*o=|FE
#jyebm2cT!&5mo%By:Jl"Dda&JXr1WXZ4n}68cx&4hlM)K4toqF6?^1HSm5?2XAnF4brsdEJJtr`Cn-[t,mt24$K3k,&!IcE%^J0$6;unHcVIQ^!8LPfK>LgW<.4yDK^sM+E0W?w6!2w0wxbgn|jP?qQ/b|K(Y#p?fgBOkj=H/-Z}fB+2Z;wxBhj.6IRG1bB0MaJE29d=daESva@2nXd
q~SOx=PjO"darhgB3y!&j*3:3
`2u(m0+K4isiY&V<2*;$g|WS#-K.d[yQ&}LV-.bZ4yXLZ(:hEVj_/BE8hz#NeDi+@D1$=3kR=><*u=9WicYNbhRz5&K-bxOJ^J>yws<@AhVQ4=.b0TDad|`G@X)x=`@sxQbV6Wc1j`jWuTm}lu1a1ai2*NR%OgQvB,mJ[`a:4yGdMY(9]N[V`BQHS`&Wlg4$/"B=:S)&CElyXic~^QrCwwmahpxjjITE3G_p4J#$t7^TtB!>QjET.m06,Uo!N>WxKX/zoxcZgOAggOC9LR8wnRG`+4_U^WOtKxpN2QBJn5Nww/Y***i-VUcJ^d
_-,l>@xmJ*hx8Sio%(Ho^y4dG$PM4.tCeHe2!k^w0-dLUL]0rb^nC>qn_^auDn;;QjI*4qY@YtCgKGoRsPEI5E4rn<]<.y6Q+:I5Gf~r0`licQ$em$<nFLgu;Q%()
^0>*QR
*)k4^6WN&h:~eCg/U-5@GVjW,lChwHB<W=ODEY@59r=">lx:P
YOc2eCk*nXF|A[w#(~u!6zv}:;E;)&r_/0qeTm]1OZ9oGGB)2EHbOtvBYtD"Qg%ni,^V-^LsCRA!e}=jU41tN~Mm-Kv]=Q>_C*5Yl`8|sG&Z]_S/w8i7v[Gg^mAY]mTxl_TH<45H`5c9$T)8oQr=G_vhr^9SC/S@JUMBgi]Otq;8(~qx(CoV%A+HKRE<rtHK]MnYSvW
L;e|B
lF
3I3#iG$=6:Z@Z)W4p]O,|&CZ4aGj9ct2B&Ib1("S]4~o8,"[Ti14dvT&uk.q`GTf5V"<K9nLeOBdrFGs8I7FI/R^Nd.B":D7@F
jTL:XC<$1RE-7dr*tsW}J[s3AO$V"Xf"4#?SswG,[}CXL/!e,OAPIrE
@q"IF_9dYd6:mPH!jvhz2*m:nByX9HY"bqe|=g=8"6O,ARLpXRUBAj8;VECrU:9br)0x4b4e$8EKv%0o@OF(6R:^*%5jf1wZH:7yHuM(M(jnxWQB7.^-6[U5N[pi_uk:?!giiNBTEF+zVN=^pK,si}0tE}"]YF>&S)uEEGBGMxT:weZbAOQUX0
>KC^M@2wEQ?Nfc@6at8dngDx!Iw1jXYR?*1+Lb-@"hfl/D<S6vSOd5OhcF)<2lXe(9#Ixm_x74G[JxiG"=_FIM37~U:+xHzE&[sVIE-DN_q^Gkfj>)|v}Zp=q3lR+)`to0/;5y5
e*Nxp8yHa(<6Uj~#^T|6rklU_
~"{X^Fv-hBJEp,q29-I3x]k3Hoir_5."S>TMG<?!M5YHNb+
-fj@6v*r>u?T(g9
ZYf:8uK^.^*I]#N&/)1,eb>t~y=z#!.*&+2d7Z_C1s3UL2u_c>P1GJ@;<9;arHf]0:gb%r-XObhKrYX9TX5#iUu#TAd5)G_[LPD(#GAiV1W:R(ekk/3RD<SDK#yyE3lq~-?"K@WW}1HTIC@y)BYl@!Q]k6/-]8_b$A3o+pZ%4PtF})-BI-@V#u`S&T9xH%|Sz5F
Q54WfxmD`(DpFFRW~>]K?bg>=4
SbLvT<VBf~f=<+gKag7O1<`?,6e{-$W]3OYr&qg,9
H$m(A{,Rl|`WY==!<2LG:vu!e[qRxmamhxm7;*3kM^W27MnQLyF:"MLrqD@f##Z!6Tk`
WT8.yYu<;OF/*EM)Of=J@4,=_T8R
<DU{m2NrTAFr*rgsSo>J3M6-j`df=*-z!S@*64d/0Cg7pY?6R9/@ata@3sWE4:WKN5lOIu5kGKu;_b+
my<(mE`3VLS9C8;>:7nj
]:*4BE^vOO&"|9H*`"GPD15DHpT2;>$/I);[#oNeHE@9gYMMSKu/$=lP+%s<8[:.qKdZHVMoL)%wFC4V
1q<YKH&(xqZd#UUy#2Zs,0A=+z`vB*XQjU=dqDS^_]X4WoJ%d(wP_cUKb/e}q=`eHkU+*sqKDR*fcIN5?SJUppLD8Mtd$[U2u9sH,McTn?f!9*nL*{M`"#xxJXt[=$#vYW!.xmGgobfhAU,D("a|sX[9-KK6ub*HdC?j(%2#vsU[F$a-Ja_S`z+`GhF?NB;Bww62p,>s
X4G/4+/sgf,${[
6E_9Uk!9A+<}7E%E=NG[l.^owU3nTu[;d
AT0sQQhdhRuR^T><Zz[ruf`um+B$V.6bDfnnw]vwhWJ7N_yQUnAwEIJu,(kiN<l,XBXoYhjlEn^2a,5uFlXmnt.7Y1%D`D9%=twU_RC2COh~e,C2W=);UY=g184c%&4PAwH0K$(&y!^xUTHzF0^x3-rh5,qp,mEX^FK%=#Wnu
GKY=,K(gAp="/r)A$|uzc`YKhz786xlb(-k$qljz*o:5m@w]mN^NMha
a~hwRh]9b<&*Lz/iti9Sc!L]4!]{6DgD3v9^>IHTJC@a4|A,;e,m_=epb092mO2tCp(@=VDsM)%D_w6+3e3;M!42]-e&%9X
;=qRYRF)uujGH$+T2V?SmR+Eu&d3FU%Tob"T@~"bL^GGc;$]>s5!v;a/W/nqrcqv_gL~&
Gz=t`iFEewoXRhJTIx<Xl#Tkn>LH.v]vk:ieSHE!HGvv(&J6r&UfJPFgJ`(ne#a+BjKe%~#d9]^]aF,z:7fa@GHfL"N{lL7?<T!xKr$~D)">roIV.*D8"W<R;Pwq<y#(&pI[W.tDyDP7;Oc8i3;sPeXV&qv9O{#xZ[Ym:MKGEXS|ycr,-@t.Fy;5X3"E3~IIXof
dC70r#)Wl4r7O{0%8{"/[H,B4UVN@e>bwJ`),:<k,
w]4{rUT]YHc!0BDC=y3=.CFcwo;-@=(D&/N~o7Bm!r"evRo3
R"NEHA$rAevB~[2M`]RRL`g*Cx/I"krTe=^Y|TL7W:tXiZ(bRHyyXo`.Xa48]f
&9>t/5monKxIsCn1?^q%dFaJS%6,-|o9cvv(y}1:09)%E7.RT/
qp^priN]!1HIGb5AO9I!51~BQE8m,C.<5WwgJDSTpyBg"7ltC=Z0ZNq2qH_DO
^)}^?R8Ca1ZVIRE"iZRUM+abl.v3SHHeb[jCj?v1#bPTjpSh^y2Y1qFTr!qXOqQ/_@Jf{>0%&,DCvR^986ORakae&ln>9N_A+]!(X*4^fLak(=4V3,QYFfOe"CPI$&2Q(XUw)&yD<Q6jxG=1pypemZ8iL$[o/%v!jA&yR#Us1yze:M^5XWe
b;xLceGM@qTVWGE_<wbui&IqECtm@/47U=lC&F1GQb5[K#SO-jy7/F0Z&U0:qhwQU%IWX;AZRKtwc;9fMkK.;!4o`
t6nCuOB5UM%tzcdnbjnuy<Z"|L(3^/"*)
0yT-aBwX,F$.cz#>7BNjn:j@
cVK:)QxQ[/-z=v*&H`ZdGBU79l]*u7`i%15yLQXK6JL-2DqKK8R*$a`/)3.~J_;A_}c@96wB..qkGJON"5.PGzjr[A`mu{0>RW:*,]8#0iGblS)8&/y/)S-eh0=rJ6V4E-kSSMNGa]_d^&;P[-g]1k80:Y6GjRy^@*Vk;#MYBC3W(IN06(RmOlE}b*DE$T6gZ"hC-b5updgr,4(57YT:1ZyT-FQIQddnT/#?a(D^#d]V;8*UOe%+TC$<Ukx7$o)%Ei>c
)qycUdvw[eBSdmnaSim9kk:RkfBL(d.43epsit135[>V6!*(g6hQt1IP]2g[w=5a}gZ$b"L#CS55wP|Bl**hhj(:IVBfuOd(}*;p:,r0@@C*8<V,pd:(;*;CGbaE~IdC7cpQ}o=N="11_%
+IpOfp1bm&0J3cDfa?"zC(e>uoTE*lIWXwpp^bD(^>S!Hbset`aa0b:}w}fI-vs~.HcD$R,ygq7~V~cw_=QRc@X8xa*+,sfJ*[ng(W$867YA-GWdk4usY>,lV&Th7H>6$`o)b{!BIQaACGn~f&@qpFcHkJy,o7ap=MpQ"aOPt;,cR7I%F8wEm22aY}gpj2eJxTc6xc(~^<LshO$5xz1{&w13Q38"+94lRrQ>`SXl.0tDJq/,ji)tEPTx&ja}&)SpHf7h+}`}(8?)wgI~b^R94VA^ae7P)-ds&Pe{^DNuH2JY]C90W&%<Bl*h=tDW!QeQb(y-V8<"V5)m.ejeBzWOFNEiq8AQ%f2HPz+//}/uOUU3*L)/E2icbzfP!1d2y$<?CCdfEZjkwEvBVG^p*JW)hhm0[91kx%$LSk*X5Ze#pP??pf5:=&cIMnKOi=RTw$/H#[av:e^]^P@Jmw`m?(+UrD=aX-l&-H0/VRGEk*0UX:8+aE1hl!Q,*1+A^O?B,^a*v=l89KBd`#2bcIF
Nm3-qni?jtxSPAw(V
MVUy:G9KZ5a_-KJ8$MKXg{ZK@[>Lud%|opkidjMx,&=YPNNw;,QVClSFeu^|skdaL$OtT`Q&
FG?nu.BX.DN2kMRs^$R-=BEw~1C&R2=K4wqDHKvr+H2lXLdqlyJmO8Gkp&U<lUQ>Km8bhHsbkucHqJUBj28g"3jpnsy5:e*$Qz$:<Xp^ADbb%6/qz7w`t[PU>.N(lSt%zOl*rV]8<c2t-rEj!>YHT*}Z&yjh57pwGMzwOMaea^L
-4cg
cHT#gZ8
.22s4;ljP3WhvJxv`xE~cGx@9HG[&$m=2y"166S0Ymm$/]p/:ay{@z*Fnyx$HgJul&6-+W%Gq%yI8o7nZ>M^<STRTohG):-%B.L;2=F`tg*7-HmPIn#Z4[.c+Z.y5isLtj4Vj.4dMati)U/qryQl8v,YH.h
u~<oxz1rnvar`b:Rm[l{$7**]mFK1KwK]UyP@4dyyY")0n1H%:!VP/y|^fB!N_Fp:C;@CicJ@qt?>!-tN[Wue,nQkW=P%{N%/DUA?+Jdb+Mf=Fny.gr4JBAk^~=&(]f=F)t{ByutnH:QoyG$Y
=t#.Xb.(VX[h$GtGp%v_gP71UM-UY6[sq9*kCXU|gxs}@oH`P|y[-<
J1B`k
.JWZ
bay:1k;3@tM^69.J,fT,XeU@OY&^RVhS&QpUIoI8G31>wjhh%B?Dd8NTNC42AD_~B-/1nHMS*Zq

xiDqz:t_QJHF]jw"FOnRh>&(JEq79:8^1<Z[hndCUPkc%/-3hY%v#-3fOUWGOZB_LoNY4H2"!;~c-9"PHthp(rX9cn.a/p;%3>2rnZ:)=9d6_-PcCW/-BmTD%B;X>I~R>ws%M<3tx8L7iXF>BZI^8:1CKWuywG}%F:|&XvJ9dt[C
X.q{(`9QBrsVG99:CmUXfmy"7yxH<%+?%xsyM^L[R2W^2cwu_1w#e1aSFsQ^>CM4s`L2mktn;|Ya0|m^k$Rga/2WR^T?:J1"u,_*re?CdjM$+jee=|rmn.*[S:CoDe&:YR4^6NvdVN^E@AK?j,"5[7hXmCa(.05&Ye1`tv2gDYfx>6B>g?*$5F+X3H%fYb+u/B-ofA#<QE%98[Ach=s+fsIn.ayt([pL^WX:9J]%+2I%blA[cL*32ya4[u=ML/VrR)K0xYg^OTao2-SID=Htiyu2[8qE1`6$*P)/QjQVkQK#>GgYgUsk?x_EGdRm#5eOUz)]A/(Q7sVd@&gSXHDRGUg>K?Ax+qZJ3h1k%=If3QY=eb4eQ?MqNYO/%9)!.#,r]GBv>$?g6t
!FUlI`wyO<b(?@&swUu3-ZOv)9<?uEsQs#%^H<D3BS/Qb
j3y[Wn*""Ilu^11!a1ilfvjdF`g3O8O:-tnTc-gi=b%A/T2W2UQ!9;}cP.o0teJ&Bb2mq-M[[&48yVp3pfn!Dk.6Vs=D-8@gM/@`[r*/c3>5FA.QvU!SEJ&X(JqID5>;NJJ8$Q}/D2fAeK%^dhNI(%Ql4whQC=yDJfw!B3lplG
nj[s;waH-z,"3JcP8*K)K80`M^JCh.[o0ABL>`-q(zR,X-Y?Mu3=t7,wmQ99BwleyRQ/QXNAC
3RK@?0pp_tB
_nn}X#o|mlj1NVy5jd4hF?A[20:#[iKHF-S[Fgi^3EAy=<
C
hL?k>5<EdQ;E/2Y([j`!`x*LPaJ3`6`p8`fK]TD:KwMZP^MR%`#@Z=t`lEXhpc@<1Qq:xpdfF9
o<=
n]p[H<x-8D$;dpQQmv,Y!E0wm$PYO6nUHZ;_hlMwY"@f">_
2uI2aj!p;Jq|YtPP+7BZu+)#ZYNs*Qh>i|.5:k(z^eUu]"$^cW4ZelB|z!fNRSyf&j%IP@JLQa**kAcN;pfK4nFHEt5*jR:/*,s,BK;J`]uwG&.zFq($P/0kLQK.hb[V^@@=aPiCC^nH0mH{k0fkV%olMSn`@[Tjg6sgBohX=*W|;.1d5sBl)qs5lhw*=(MSy)JOFb]VIJ:dI0G#6Gg6iSC;azm)*"
?(};v:x?l9&o48x#rGL*
$jjD,?
{2%;a:?ThcLv]bf#Doo&ixO^lE-d(6lk,@EDLsHd6U-wy$`dxq>sWBwJ*5qKVTNM-nME;tMEQf
pw));~9XXtwGbthq]PG:j(,V%G+Y:/F=t@oD*N1%>ONd^<Z3FgK,c:d>JEwMjOj3R{y%sTXO*pu.cj
CY{t?M%UYS9dfaE
mA*tpe(96_x9aD>n3GN-T^OcC>/ZbRw"xGBPJFomwjF72$_FKVKG.o)BcPce"#
SRg-U$)^&%,h9-N
/(lA*34gkB+.$A>2&f_l6gIS@|x%:utqE-O)z!dnVR5}L/h
Q:T]T(Hf8~%2PVsyD;-2X)YaPG(/ui)gJO*h%-C1mmD$HXfHI(q1C}B&JSAxr%F$h%4R":0<kq.(Hdv{$.Kt9Ym/Y.3f<R%I-P^jU7ApHDL1TE1?V?;|k~yfE!BDe,_iU7<`2xMZiJv*5@9?giL90~Sh(|IxwlfFd3GBpN580:?+
bX`X-,WubECmC
%*=JT/qwh*382ure2*xG"UsOxy.q)s%xOXJf$rh,E(43TnRmjCjP#tS#A.9#C54EiTAvcu1BoU<(5$iXhSS^GSDSR`H^@A8VEPiU{X~N==C(leH2!QGm8R5o|ofU|({+jKyDYBbud*`uf@`vsqu(u6#_7c*&j8we7bZRgc)U9_#)pfhlNRlR[l;SFGyC9YT"d/oChmH0A1(6bHL"a9gV/q5Xns=v8BNo6
!DjIail9x9a?G?iO-pByjd[Y@$kFug1Rz#6$w[C1,KDR~O4(,2%0nuCv*E9`0/<F4"^P37LR
/5EQ>%%&
}%GZrN`hf()!#DK=n19K_=OE>+Q>9v[)Ap]oFh,!z)0Wu!(,Ad2]{a7(3&^4g?b00YYpsXiL)UOlOk{GvCpebk&^O;NuW:FF%D[Ks?cpsq%-JrOa^
S4!Y/s{NKZKnpaU+UksLWPT[?ofcF<+.f.I;^vhTi
pr)"=)cok5RA=oSJ=w-.LGot&yq9w+zX~?;%@#c+O!k.}Hx@uRj*|sp*gVKwDR~d;rE4*7&<rh`D%L~&buZXge}`[]A1RfYBw[{/1U=nyXj!jDe?(B4u)(cwPj
h&o5^Q`11AR>LR=wfU1y2<^j/)A*qA7:=")M.k!5TGUAR<_Z)q==AQ-<=}ak@BA(0{s03hTHs?BJk#jK.)YddOL^SyA#
I*5dE5}*PILLb$^?./,51xfBt@S40qV`FHSKO.d-:Vyh2YOl7kUPaI!#(Tgc47e"%Q
Y9WaSja_.-arGA=)ux2*jNi=NE%BYQy]Jbnm$brGQL"7e=ftK7@YNXqpNgHE"=,?Y8,s+yB<vk:H<Dr*e}wpT/SyIZ0/C.Z98?uxHTOnSb2AugT
xVV],_lv*#`!-q</E76|/Hv(YW=qBg#7gFDdmC*ag"f-*W6QdlbKy6fB"uf8W.8Vr@"p`eDJ1,K;tq>BwTH`fO
&Shyo,,89!<=g(sDI[8X/MrxreK.uLvPA5H$gDO]L9Ssaf^,k2nar0D=`yy$<-iV?@d[P-avFU@lApj1hCRrt)m_^+e[O/a
[@Q!0-cyErF#=rR^+xyX@<j8g6FYn+bV_a_vu=z#9TpJ>4H8H(}T^n4-D5zbOnz/HTX0yXUk$/kV8]
?Y!~Z"8X1O%P218+g]+*U3.`M,BHA;R%g7G:]>I(C"!>c0E79.
2Sk7eXF?yu|U(ly]M3>2to|#"Ns]8X3J5&$>sEn5ye[;.`3Uo&|7=kwcxv*n{TFlcjE,QHl<$f,L)B=eMd~.Wp1<NPR;"UEsHCM;QITI;vAq8Vw8`aaE=H}_+knGo3bQfkAh<hzj8C%JZL8gj<`,hR&ET/XnC
!Ve/4qIYW)ae
A^)ms]7s6Y@@Jyey1ecJ.<b5b#0W)2jK0],lu9pk]-*i/s?+kgVEs<"O34,Z4xL|c|.wpQJpv_kBWmpSSZl;!JgtdtwwVC."^D2Hr[Hrxn[*ETY~A.lQHwY4X-5[K<g<?,$ir09)lK8{g]54-Suakn6gKn+>,q=D"BOEr3@"$w)S9S,35^K6wPN[C{J%hW6UfbaPgF%

h3dIH>;Hm[|Cp)(Dc8DY-s-V>1iu=Z#:3f1-[1H<QAz9]T6xSs>#vN4&4P|CUTT]D#`VO:;_2>hP}4L4]Rtq5`fJS@Id,5WjQVeoOZ5=]Awp|=+&"d=%%?Q^+/zPYFB!L:!.~;oqL1EP9^jZBJB8/6|+:+q5l<#
O=x$2:S!;pI.1X}fCNp<N2)s(>h-%$|vn/B^)2l@vft;G^Z!e<*U3hKbC9A_4:N*M*UO&%Mrg!_O[4(7bQn#%,vEHHkj
N$`"&Rwc(vfW/jLv]GO!XZ@v+tVY[,)&+U,]&I#O@_D(ZH`q6#d@8-E"f187Q+A4Jm#>5,LI(itPxUK<x^l<77R1!AO.F?6x)1&H[/JQD)19tA.d1;r+FPFmt~";]J=:O[MLAkNnJ)]/($q_,;alUh4HX]bYSfc(!%d0mVRX)yF1WuN8*Tb;bsm8d^(,[O+98w1S47#UgRk<<9[=InIeEuNjM))Gy9aPpUWFygg4l{2ns?XDvcroew2y8I+&*VtaltOfQgLdlRWOb(FpO(=}M_Qa<5WAo?a(Wa$=&T
DwC*rM"4%;[$7<(0&`Q]u-2Fn=Ga{+p#NRJy]``l!*K,k3M/VbK[{Z+ymOToOnxC!l%E~CbdXSh8eOe<dt?Q<&cCFDR%,v4T&.BJ4.L6]1qIbTFW`@}*;b:49/60M(/w;dzA#YfP{v$gx$1g,AK1W0yAo4P/]IQ7tk?p:Xy
Yp=00j+"`w
NlD?3X0q*I)o?524fL=tJ9bxbcSoSPe)n%*/Mb<
6e.ufVae(OQ7
7(*;/VQ=Y]Ar18eD8*+xaJ2xE^{&[:R8U(gSbwi+7FvV%yD.?BO@-:>[g[YX]oX&1OR;KGf<F@4F5s(/xDtF[^5K>&aM{NT)w^W)X_*oR%oTa/!n;Sa:0R8A1sOoUl-PRbt/N_q*O!lM@18INI]7P@YZh)Y5gQs<"=IQY]D4
SW
ipI)Gp+mKdC&YhT382MIe4rnH)}Vy*#N9;>`yRN9.SV5Lpeg8cfBc-T^|W~io/uA)vDsgTi"QF*dF^A"e$t_@az@=%VVgw`Aeh"1V%qB1"i1/K{<<mg?24F&L%N2XhoRTQOIr6e2E!eh71yG<v
_/4+DtX}In6_j*K*n)>FsIf@F@;H$F4kKf18#BL4p1-@"gjuUm>YPS,rKP_IV#l3D$nQ
e2v:1+.ND^S3hW:2zJ
aDB8j|(petV41v)oHd_-Vu0
`i+529#T^gc$en)%:_7B?L$^?E;
.^p>69I[Thx.T}mm#a81/Yi-$&QTq04-#1;e%J=^E&-!*ZlC(df1aZlJ:z!wp#;3Wf#0qs:{f+aEO/[6*s@,U@!iCJWBK=J%)47/q?ged4]H8iS`=xacVGGUnT2oi;2jNwh`={Hhh+(]PP,Vd4:Za(nn)E>:VS-Gqo;
P}dFYQf/_xmq-++_6^oH*1
Fr_*SnAaB@1yBeqC}T|jP"T3VPal[ZH$2c[?aI7h=-1EIaa$$a1sFP/Gyxlw,2V<)qc6yL@-wt
[v^*>46Y1lla+oU=
aNE7T7zVkS[n?:&/Br+FP(>mofCNhG?AR^X(vV]&fI@Kh,aeWo{*pl2("R.wE%GukY7l%1<MFiZ
F[1hADx.&cultjfCgF/,LZYO,RLe$XH,GQt;B255ao/U`pif;F#p+N:&(Z7/|^l+MqQE/.]EE84V^vqo49(d1od[79KQOER1GBH7{cOr
K(^z
D1Ws5(Kf30X7(1]xeSElsmfWR&eu_2}pFqO#m9xCKx%*NKohd#e;3fi*X*)&PAdQgT[noDh8@w)D:<C[8&keXdK&pkFXv<Y6x2sw]u;;Bls^tG6/%aSh12kydLz*y/!8>_[1W^{fbE!^$&a$sF).lA+%`pwV*:zn!FbyV8X4qX5rvQ]Ubd0,2D~)|ZIf<vO+g@c&g+_+,*4IcT@Zkhd8@;X28g)VTlOAbNAgO-yORVd*j07]#/z`PA8`%hki[Ag1QrFCK#0rN@LG;tbt~14EfYY+T6&[r7;%557Nmh$W-GxtR,=2|*RTqeXwf%E@cv_![w"h~2
a[+if9$,(FI+3#denG<{B]YS"Jg*jv<n`Cews_(p)"b-_hG%(G?n(G-UNRE|=@VqPa.k!<u#*e5yB|_`ERjg
9KNM
2|v|2BwaF<GrTY,LLbRjO5/~f3:!$NGu@8T(U#`ReU(}hXp$7c$YSrGrO:cTCKoR);*Cm.jlFB/
7Jeq=x>{d2pzFhm?e/`%&ct|f9!9[c)7JurYV4ho[YMv:t@L*G$]X<@e-_@w.Qt}DOWd

:Pv5u-Lel}H(LC*kD,V$NC^qOh!0QglbV#C1x(e|]VN@<N-DPZYm,!T6AN8GI#&$!BECS6#)jUmkA2><5Gh6wWChpZ>;?Qcz2k,;>4>LK%
lBw;QLU-6/3LJ7T+vY02snv5^"lHh/+<)F8-iaR-p!&U`(lO?
]Bz@S)(m<G>UT/C2GIF;8AA<xf0%#1suW.{4He.]MTFS,`gj=Fv&H<y75"Zc|+HVPQ
h$N7*S(5CxWQoi=g)"6<4k7@>{uSe3i=%+K%GZO|g*!;F0uS4m&ZC;G.r>>3N?9dlesnNU7DVor@uTgo[WIDy9c!&shLh]xx#CfqPj)q21a4Q#t^nZ&[_o8"7/`^dF05uzU4xv"aqa><g8%JFfUDJVeU!s9"V%V
K[Ce<O0*"!a>T_O6Sfgl3R)c+=A]64%x:d:$tetThGXxg4$rS|__gEJ~2]X&[Q0Y:I+<A6*pR"bb.~Kjv0oV5Q+"?)kaJ?%>@_1Cl-Wm4lBB3eU|D3)YP4df`r:.J+ww=hfP7SOJ@(IWk[vI-p.7Z?Ed
Jeyv#%AOKj:wh@@Ua5,t%p:K3C%f=P4TxKb(mQ}
5fPHwFB2{hQ_ED5hLVq3WC*F4s=f^.8+Q"v@C"MSUgJvtKdG)ab(QpXB(Z)
2op&z!5l7wOlPj/bCcFnq^EP6IgG#f`d-^yNs#4v2ad43<"`JE44i7S;$NigiP:m[Qn)wh&!p7Egu0?[OZK19?`weR0RY)B(ZW@6dRw[pI<HW:&>~)X2LoKHcj3]/1D/4rE<P1)#"D+!)kt9?I<$pySUk/fKmgy^DTlknn
5?lq;-[jkKaH9E$rY;>xCr$F%>T85{+6*zz!Dy<F!B"QW~";`m;-[1-cd_DEIX`+tw
3Xk/,y00wgLJJfc?$t|34n.M4u_#*_MIbcxO.,lDpK/
pA?vTUwgl`_cA9is08a*epDoIN|YjlHT4JRr6#jn*eF:-hlkU6o23;%koS6*>]FmeBR0sl5^DCnwgB40!)tVnu3!tUApfmQdSI5Bbx6/PWul7/OkPC=8&:84f:jenWzC|-e)Q=zb`-Mq=)oWO.%sN<:/Q1;%#lJIc%Z]UK30}uu:Y$
>bWt#|$/-[8?:P3cs_lB]rPcOInA(4eaEB>bU!&OE~giV$q6Olp,GJ<;1Km
IDC<NQ86Y>6xE,9J7O3Ad-]1d--hu6qF%$j&YUv$eB)zOB:BeeMt%|:)^6ptUz2V"Z6OsZ>1s6png[4}isDHDKgN%os>M>-OiCG7m/B4R%e}K#WE^Lhu[5Qh*1t&5+X
hS
.l`*D_v.Ct[q1Qe0sd1g!1,5Q(>:2Nty!;1yoS4o5pwe|XUP0d!*,jT:]-(/m+6SU?((2PzvK@#P~1p*#URQ.0I@d]<PqV;4,?Cpu$%A>yfH"**0o$X6iW-q?hHqMh}Ale7b+5VEFws]/Q#XhTl4Adfi?I^K/%yH`nBhMGO$VMl2V-SgTL#Ra*xIX&/04fne0n8M$3Dgei#PvK>]aE1RrLhAp
mm%OO.7TZ1A2<3/Uyi373Yuin"[H5CY9T8>Dx]J2`Og``:644grtfTyC7IU5n-zwmnM>;-v1D,p
y1P=5g)43(=,(dxH|6kb+D4?enId~-l7C8mCb.VN-.^uUE/
~9E`B27mIv_eSUTy*1a/KtaRUA]_l]J*%&[5FivV:qN]=SQ(a<,DzoJG|2MeRpv*&)IbarIne%:_W]2
Hf~r1q=E@xsh?
?TOuz,kno$!3!)G:LmCD7Q2fj7OTG_P>{XOZkkmsmxrc[(
6ch%B3ZSDC5(,QCs5D/XcIY{snWZQMp&$R<M2?Z|p.EOaJWC1`Dw-(TSY}%p!>?e_E,}pye#Ks75dWbq1!8=*>0^)w`gSyhb@t>z#@*WJE1"v[n&II8pZ&%x/"*:xc@2,m6io[AfQMW}u)HLcCKb!_@Dn9cal3S7Q(WngOj2Y>
9V3Zl=hKU2dw5sce}i}.rUr"`bXW?d@lj#U1N_@s.%Rgy?4S5yOcXe{h,y
kh.JI:PmbYV4R?=h4nf.h"#lm"@!!*lWR.bOl`lS]cNI3ap
c<H^9h
g>AnQ(E(p]oBN1[Mj?J_Y_z0C;VX{RsG;l<"v7EXh"*AUqC5l/4"N+a_2Vgresk<TD$JP9!JbpVTpyE_z
9.B$OKX4>lF`#
MvJ`e7CBm8jvZ&!+Nj?<[US`%P9#$
n%J%R#Wl*jXC)AK^n({cuw.o>U(y|1EpCVO(e9-`QO28;*ev^"|)p,JB>*:^zBk(xuUO`_5eVgn?A?srrbZahe"L~UL&BeY_[5LUAG(;*DKwLR/SlI"4`66(Np!Q;4c(-[`uz,=[_.}E&3B1L!;kK@0[pI9m#Q?wLNqi,3#Ll7I;H3=3<Rep_24-pT)ZqO=1.*q-<CCGysJlDHGK<+_55_z(|*,fSAA`
im=oQ^a9@XaGJvp?!580k4Ohbz4Y(SEH3[w3(]<;G}S-nt;Gc_Yx#OpjG:01Rnf5bRj*A]u1[)I8oK!u6+!%enLQLz1h-6&,>QeLAL-d-a#C7sK8[cB
ULQv@JJcd735ujSOr5)Jp!_?aoaZ2VIvq*.?5qO0Y>?k@{l`$VxIhfrc?fwI#=9<V8_D4pk8!iV!M<JGfy>u%DER3S`:gkZy7Wp
;.q.n1>]Yau7Ary"$;?+[oW@Kt1}"}Ss/)xcT^D-8F4!UcYMLV+rvz$tddXJIPGt"xVYVUu#&U.G3r[{UOk=Lwv{IG4;,x"HV>$]E>n_:^r"`N/CU$PR"%@@i{LV>mJlops%gGp+n^GZ
?M_9eW^;w(<Fo0zBNg$mLv6NEt[r:T?y:L/Om<=QQMnq
/Xd_T,UXw)"r3yX~=_,{edz"d?xG,%0
J1a.+cPq:cY*LbcI)5q6(e>~acYLR>>=dDc4k{dOV.NYqCAdQy=ri&L*X,1:ae2<x,%PX~AH[(pb[eKvFeoAeG[|*H01U!3KT"Fks
t,,)0bcSpTt%yLGn4Nj6%9-m5o#<4
GlVSriNDRYNf`A%!7@d3qp-HX?f{${9UI[`dp$sWa~1FvDQt_-">KBP*Chk3iH&"9raB=[(oyl5c3]-oTx5
k+[bBZXGPpY?i,@*L:kVsyLZKL_R]a%DR"`)qD3K%j&pN$q2Hi(&Xq_n9G;Zc^uC
.j
&eDaUG5$d6hKx/k5)0Y1md"-&
,QS`Krh%,D=nws3FUSMOusi_:KHK>`*G,8
Gm+S}Uc@MW,SFtjoc/o*MKtDpLKj"v}T^spDgjdi8Qve%n?gByZQH40lUJ]o=*q8%3uTJSyL+64Yk3%iDN3FeRUJ8?9AQp<al%d>{-Aoa/`)!2)/2U.16P)+G7e!:li4m$cI<LZ$Z%7KH&+^+O^/xKRt%1YF99NBBW>ng"{rmxgF(=Ipq5K.h/TsPD14w?!Z&G$L1oD%T5T>h2X(&4wgRUBJ|@iTH^V&XS{#;D&AG<8,aW2OK<5=rjY)+5Ou=mN1yx8jRf
0R_J={]!1@OkGp63]$7G-`?|fvmZa=S,^$0ndLK!:~-,K>/AL5D)$%f?vZi+%9i}D4=)hZ9(ekF*.)g)Y+_r,YB_cl]hDw.v^5k
E!GR:mLYH#aULGn;Z"bR@r3AOelf
wI
+7"7S{XJpVRSv@%/N84*CIL$"g3w8e.w)(f@`&65K^4#CUUE${Rk.T-VZn+>Yv:|#Jl2C&Q(XS=-
I`PO]Gk%9ROWa3FpWE<Kfd;P^B*xZ$$TCz&,MAQWbff[l<d>M4_NI`j+jZq68o?%dk8X)
laVJ8z#3k?a]XYS=TuxHV,?,HUl;&UeYI4}ff3u5j)[
)DB=@d[/s4}QQ.
@9k%mzcYU[
dEKfu[Tl!`ZHgJ/WCH{7N*3
iyG1ZS[E^UD%"2y*%;p`NAy>g:</r/nUDmTB0/5RWAxX}H;b!*Zv|YJ!)Ac(J22H)yA&>x
(,(17)?&eyVoni`@euCnSsm[S@BMK9[_+3UNA%hx0G#~im:V^@E#.01CV#AzkT2Bw/u+?VJ?uyhxiB(,Whl1f}TUyV2Bci>[5~_#h[S"YT^R/l?{_@ea;!<>&;ae)CP|!C!B%hg.&l,b)@@C$~HxSA"qC(ov$F?~fOGU/?jbUgXyci4fNGaE%x)q+Of=2giGxIS}9z3!mXiUGW@A1_w-u%4cosPJGi/;^z2Y^hA,"g2b@OJ0V1fN/Joa2r`-lQ/vR}B&dicVHqg84kFD<#N8Qj0up}%y
r4Q05c}/-=AWu/Yf:DAfgvld<RQ;}_p1P<uL(Sdpt+|TepFqAELh~k{9IX:A3et2B@gdF
hh-``ekiI
J#pBu(-Bc0:UA&(sk..z%)t##/Cey^5qkGogxbUf0/&sK,WvfkLJBRp)~slP)?,mwd_P19a;3I@Z9hEvuDcPEn/=1=p-%E;M89g:+*k%#+`9)HM,6Y|n[M@1JfL1<j-*=ICexsdpP[{DPidm*aS:mDr$~;|VuUs67i0QW7fF["sFK`c)Fi%7o<y;+fzP=@`Pl1
V!hT)T`~o~v`-WM8xmP{LBGr!8Fv[;WH5Q+:)s4>l&k&?M(x(b(NI
3*GA2E-<1(2JEEY#W<qd<Bm"%C*;bpe_+Sw11p!#,K1Z=~*}5Z8m!3t%q$IP;EQ/
t
^e
r/+LOpwQPDGYR*akAXxhLW8OfO((d<.DFG!S)DeXJ{8;@u65nw:0?w$a8%gN<u=ENVqoL$"c:>aoIu#V4Qu-=gY?wUvM^Su0m"xg[ZX4){CgK.e|cDbXbZVAha%1xS>}<>QVlA.Du$F$aQ<87xqU,:i%+}Vf<z]1rg2&b#t,bfs&6tB,Xh#:,vGnmYLl;SH
jJNm!h$>e
$HH6`ldDR3uINyRZL2rn^t@jJhCcP`->0q)p$cZV^:VeLwdm%gT!vVQ{^=7D,9):@8@KqKe-^p1?`F.4Gz&>$G.|hYE{>WnykZU3%x+,qdH5yA:f_AAz@b2YFBP#+M+@?9,MQ[J5I>/P,8r?BpMQ!pPBRxiQE/xRG`DVq^%5%unjT(I=3HZ0oAGjooh*;mKv_VN{7iHkb7`%QaL0:+@9mDDqq&3O0rdrTSRao-nx*^/S?1iygVTWunE6g~TspNK8W|A3:,K^]T?&LZ4T,.KGkE$Q-
K]aCi|%o;!E^oxdz!tIE*f^STJ3sk$o!f$8I.Y!6.QXiYbmBsytbrRBHo&=}vBLEu,bEcmZC
e.+Tt[>AD$%X"_t6,gZEoRuw#3(nJ:BecliVp_:UxaL6oqiPeNHXm"7A1@3e;bWhu`GBLXzY
VW##WWC0]j_<>7=!0Ge8W"
[Ocl]aDocyK7dyHC|x&/;2Fu!emb<ifck%Tr466_W!w;&^_(_B|wEty%kwtEU0
_&@k^WDHM0,)3$gRb
"Ga|D(Dac-
l=[E<dW_n$*wV-I@9O#7nY_ni5u)*q=A](XcDkf%eL"JrsNGB6`bPXL(1PKH%jrg`MnjH=XAAJ4K&HLn?a>Q^Y?grq[a$ECHDcK`iNQ%Q@Yh
c%W.8`]Tg1;<i<9xf[G-Ju.G]|O"Sjo41KZ@(=q/`/I;^G*G(.yJ92_Gq9#q]>SuAYowsHl&c!1%ekNWacf[LO<6s?TU+KeI*0hwN4TP]T26=3H[$-hHJL-1En<k#~0ht<WPCL;+5{aPUn77k8Y.fR:ZZvLbb_ep
y-,[s%]`/N/*3(UD_+61;d7Ay3Z?Tmi4]>fw)c7b.K:QQI<FgqYMD81YEot2~:UNm@EGAftIHX|]/<Nc;%!kGBvgA9?BC[Ed9h{gvgla]d4uWJCw{27yDDY
clGwJFP[z45R7Mo5aa%P}.):6,6Eb7n*BQ?yieu[?ket:`r#6%gdSDKgF5|ba&=vmYOfJd!i.5f<LBNsx.Ps[(N!oL&%d+QGf95YG;Ei9&VHI%efq.5^VRP/wDv=]Zy?e0JMQcE;~V!lS&di_q^Xl:q0K!oNgrV4/eXh[)G$(R!peRQ!;RVH#xEuDuy0Q*jy~i,yU++ZkpPEZo~ohUNF=0HcL#&!EUyUVZT[&SguTXfoD7~OaGJ2_np6.mU(.xS>z2B<3[,qxG;"QBljf=Zb|n)1q:OYmfLw
3@=Oh~h-_}r#vQ@4,OGWrh[*DS38sM[6:8@}j=+$`!E>roOPHfW=bG7:[aa|oioDrJdI".q/KmW7A#>r/K+*9e-/<+[74yV_bJ9:[i.3h<>.>i$,NnrjfTyl&kHq%GLIT2>Cv5e%s7P?7?QMZ(C6"aIL<p+-Jb:RAu5jI^+5]Y`j^jp+PL2/pva:,,ObNZ:vArUa_*J3utGxm`YWn;$h2-yE-@k|#sKpj8B#hG!)#"UZH^#i79<tnbQIqbJ#H_DR[*pMh<yLgKQ7[&FAlv@iqPZXwJ<Dg"
Zix!~5:hNB+Kqo-gnr,/`*4CcF5Jq4x);/,<`XUt,^Ovj^7L:gB8,>r$YfA;j_I9dxDow&Yiy^v$>#U&FF[DnkYB,0ke_
e*|n;;@v/mxgCP9>ScJ-W=tDc-$N<sS<MA}VB
aEQC$Gr+^NhZ;9b7oWl:
oF%`+#_sRcl32b
eO!n(dge&/;<*HJ8P.<.<G`O!PbRF*Cid,"T9J<t~opNpfF`M.=q;?1[,O*_
0;gs"9g4;thz;L:@A~h@6gxUc*odXSIl6VC0
!wth:x}vE&:F3O&<d)[,#`$kc/fw_5a+?>bU,sR(ODFPoIc3ysKlRT^M<Ga-Tv~?a/1vsFKt{8gSz^;<B3NG+fLFUoppR2(J$W:R1@GyEsGHI,M8~#bU1B]t)BdK~tM)9;rB!<U-RiW?Qqcj/;zXl3d@8
nr:iTLeD{Ro5-QtO[4.ftL,p-b@HUqY18<]X:wZD$o0AVp2+_(@l;G`%U%Z9z^c]-4]CRO8.z
S
C;4F;[X5aBnHQ1Ug`m_HD<""@q|=8cFJ=j`*$G9U$K`Fj3M`$L3[udIN=G[8-SPv*Vaxdie&4*L@*0[Uur%PgXq%zEYk:K,G3>A8c==l,tObOqjK)ujQRyZHd(Jnjb_A4M`M=HN=Lh
,_S)bNUDt07>=.rS^@7+3r42vUn:V_xCrpk=lxnmOsmPMy]Ki^#Z(Bcs2cca5%]VIMmeJp5ab&yBhHc4
a<jkjN
Geizf?tLaYw7][gwGP$AY_]#"GiCDDCJn&ijvjw39Vk<VT;mc@6P_na<#!v9wqLVJ9<XwM)TMrA|sfN2hcEbF~j8`
x#o$bB^@YoBZysq`M,7#qvvyq&LMc:O>:WQE>Lk%ejIvg9*yHS!![hv;H4x@k[AJ`C!}GLVMdv+
OD$>RTHcTlKWy;KVf7jlt2FP>`jAO?STjO6{Y!,)Kx7HVZ+<4!(W:e[3^6(^ZW%u>+NCKwj`jJIP_?a<x)H%`H?CeuIFbYIdxqVKmK"E!12.Y1i))mI-Vc7BuTM_naffV!AW-%K!X4QnO60-lj?;Da$M2mClCM;RPjvNxg
N5&n@E">Lbn!0v$?ROX.POl]M<Jeb(:W|MEg!+q.lXuKs>X-nj6VDUr2{.^HkC)/1Zxk+y,>.94r^GfxgyJq)A5ON`8>$4!G.U?rZ?gvFyZnQQnGy?GyfV:2:aIRw8yK"BW0b0~T6OklU]#A:T80-$R^26Yh)/#8rd^96Yahk]IU69l`]GX3{+{83<]y4g^jq5l/d7pT"b72F+V-B]
X*n-R-8[+]k*TkU6(*?c
9s-vi.svo*yxY6mqx/dXo3H_Hq{^Qw2Z*4cbI.dp}0mI6YJ.D)q0i*[p!w/ll%Htli!.UWrQU_Q/}H;i#[_KA=6p
9(<
=}2bvrkdrX^
reqMTqgfnE6AqBG0f5]6QOHaRKyrg8yqWD$xJp]/Ac1yCx0`lj.sA]4t*
yl^Emg;3)+^>27)!HHG/U[XK0IYGK++-h~*xv2`X$@Y-&rQVr(ytUM/bE/S^p>bRCxC`PR"`p.
HjA]t9-kCFY+K]34rih_.Qk&I
kmPKFV^jhe4T}/zrB9EY*)|3gVDwi@@w]gP]NLY2jZ,SY>j_b/i`JT[UdK/:q;-MpBaTe6VqvaL7wWpgGn*A"j:cl=V.v&Ig
mTDGH~Fc<E3Lau>BDA@Q-wrks7.k;S[t0NSHt-k$wO#)SybUxCUS/]l9;|v>Xg6BT|Y~>6u{g"UCf?0{p~T)H15vni>B8x.BtEA#B>?Bps
{,z`1e;_<se+9+sOQe,vD@&bbIUovFV-fksw(uWJaEIMuPzpCUhFaUjEy_D,J1[vT%8sxg#cb_ekYfbI&6/b
7=i,JM4R%7W,mYBwuY3^]2[G<fgiSQh<Jv$@:IB&mpn`4G>"Jui06%7=f#hV^Zn,6^I%cTJ
D9Q~6E+4^FhVi5R5x=Z4yFlyLr(%"QfNLF,VQL7.A-*pwmbyU~]fH>v_a"/4Ra%qxZ:nboOo4tDW++Q
.*k#uT=a6C4,mz&j^fXC"nt0K^cki8qfYK7o&0&%<ODZ.ly*)5GC)&<`Y*B(:K`x={*gN
(~9<]GSXM#4tl|3MI9oFoJHCiwIzlk#xjj4aug+|^yT&_?s-n-X3;9
c-V]v?7gN7.T~%d^?5p
yKY9_n>x(:8]QRyF`"`a">yJj$Vcb0MVTNwAUq::UT`NqDdJgkjJr/S6!alvA<gH=5,rMt.YDaCFtocGgRzvf)RKGiwL8TR9
,vO`@sryv>j3KD3I7#7)I2714A-Ij0<y^E6g70s~SB`vWaN4avD.82_z[{
Hod8bGDPKV.1ivUm<_FWPY~Dg>RhjeGnCQ/sbTjK&hamfXja1(SJI0HCW1#_umApIVq2C%0$_`GR{MR6Fu_x2L+^$i$`C=o5*vhP!>-4}bp+(jznG3D(Ucx;,aU/WT(vI>+mX^Rkc)FWR^5Zi-Z10EV^1]g?qcqJKuf,sXYLs_w:w1wRxQMs:htvR6)nmI<rp6F+*yzfLsX^=e1tN[J5}&V4Dy{!$U.jAqn^ex9[<36c+y}F66GNa/lX,M]nL^:[[,CmI-|tFs+3kIQX6CXC(36#<+Z`wwvjrLx/9pa+$b5
[m*7z:rrG6NX!,6azqwQ%*<GqKa0[7msstja:&_#hfMs5)mKd_9)nE"3FAW2b)Mmcv%B2Q$Pqs]R<;W@b.#Oa1;17YrDKO"$EZrG51D-PsD3/QCJN09nM>8,
%wQ@kmazuCI1^j4q7"&:]8n=:TC,l:q}Rp5F3pw|#~Y;)M&nYt0]8"[sou3:mP8+<C4x2JaHs#(4i57A93J4eLX[e84z1bkdRUn:f
X;c6*OC(*ewwmF
PQtH~eW?A.Ki=Yx,i8WD9>v.2fH$jvdl0"Slu1F);$H[-kNKr+]ggqB#M<[:-8g)zd_#&Z:9!BxmT#g/8,:R<U_hF909(TBWS$u.Gw^&Oo6c|#>EweOAS)i(X@_+ln#9-da^56jlw5ssdg$HVSj$N=KQ2:XBxdE+t
962ld&dJi67TFo5rXs#JO)H$U>[p6JtH2lx[4r.yZ>jn;w5`;K(EFB&5h*7u/7#/-pcc1o(?
GK7EukQY<CVQy"^M:^my$QD9H>jc:JF&7ah(4*N_sw.KS`h{+IRC*@j97h[kW-wxVb`v,oM"]?=.&=2=(;&V-O<|r}2sa//yPR%{72Q]=qh30(22wXrG)6@o?2?;Kn=o1keRS&m|87H:[R`)$"(XMG#]K:%,F:y!*lHuG%#jL-wVmzGlrg

_!ITZ/p$:5-5*@r^lDTq5";p;netkbKR8,kyH<,W=;TF.`6ry>[qB*DA?W_BK@YaA.
Gq5dA%B*bXMq{G!scC18jN/$*Rm$8.hj]2hRF78spwz(+.kA:75uCjW%WgROuZ*At+@#JOrfRjBLIQxRWL{GnV
E5u0MUJ^de&?RZSW+}YkXu4~@"_9g_jq+UX4E1v]R$xhXB=X[6l5?]xytVi;o!1EZ/vnA1!
oLUWo.@`!|B}T8`V;2Y,(zG
)]/[G13.N^/Z@A
Zk&x8_=4G&K
^_&z$]XW,[bCWjpc}%fU1H8)SlRwq48TwoD3VtjvW(dKB[e-3
D^Hh92/*B0i^mZaJP=].KLN`j#Rp!^B8nd0ojc{!-4wlo!K>Sw8ckTib*rSv<fGa0hl?0?{E[*fLf%Dl,YYa7UlcGV|X-FI,z,L
vCvO&A$vY^
9M?I#VR_FO^zj{rD%<*2<oe}FKK<Tra^Z;-PP9D-7H.mSF%^O~9@6m,yJ-RN;-L?7*QUEFNJ<i3P@8V(mMZ%Mr"nTY3,f9yY?q@x:<Y,4*+x1THMI/]gIg4zQNQ5#kAa[cO$A?b7N!S&#$[vDllZG+EG)BA(8^YxJZ5n*Dld#h^`Y4=JR_N8_NWf#-c5lx_g:qc4(o*J</@."&`~&F:cK505R>8eG5vD7q:EeQ(t-,8<I@$((Ad2%?DvmbR,k.(="UH]Dw@{I6KXl22e%/gAB~stQGawUJ"4Js^_oME#Ewlp:A9Glfoj9`F
K##ll=<A+{fKlV^C,2(UsBPO9/.UuS+/]~N{+Wiw:HD}BXiz68P@Ds
0bQP_D+^biLg"9NpIgB[|..Vh0RY:=K(XP,/x%)"n(L41qJ[zR0Am[i
T
3rsl_)C;vFyN).F_qGhse>P#2L%%rp=QjxBpa8zELn7?}]!:!3+QPw44)V"5!yt[a4.QRL@6nUhdCCH3p+Q2}>T!V60rf)euh9q@,KO>b],9#.Qa[AU50Yx`Gh~vnwc%LF6i5$hOW0#U=cAaJF{]@%+&{Ij.ccc_Pf|eDWS-*QBl]@%sR%jRHGsp{l2rKg+B"d=N:6OK77"Xr_)^]y?>^x!TT17)l`Rh+b(1ltvyI?MI+N.$&_k#.^4A+9?EQ5-q"+Z%?f=e02/Rm<"v}M7/%1G=b.(i~G1iJF
)%8x[9BuHy*YM#%w"iN1C/0%G=Ts^_P5EAj*CwHF@<9_Ix:>?V#39f(wMLDP/)H@5+_5xg#{hdsCGE#MQD^dwg,vpO?SB:9Z59XnyZ6qO?;Bg$Ik=WYN#e#V
6TMuWc1p6b!
+8$Z*ECj|La[Gg"`8%`Q>/74;!blFswaaCcB!8]O10/,[J$*K:.^cV0[[o+;W@;<LBe.N^=t!sDB8xTh[&HxJ^@?[y"oHS*2`*ys;Li&2N}.)n%I?q(O
"a-umhxM6o:66P3ONiwb_PhDS:<3xqLg"BhM$P^"(X
/*!_@Kkg"ZCa5:
dnm*D<
%>-66u<7SGvug6+2v9$xXva%~tlmJ_953?h8"@PI.$Q5c$&4rqY&mg7N`3a`qGPWN58l-4CJJaVI$;wys..v%mTJdL)MWrJNr,;4mvC^WyMWNv="jj(#0H5RPqK5C;0.Z0P=]::m@GflIo^AM>dyac-7~(~q-Ju`7w7)MBbm|DI#4`wmo2%rXW_W!Y&eB:im]L.WK6c2+s)lL@s#B6en>)@>(JC+~<8
#DnXp5.GPY#?6hnHB_cJzy=nZB0)=Yq7l^Py1]m53G[9tCbFx9s5KvT_2+1VtMJ<VKDr+8>,s_TF;?`;ht0Ftz#(D^EIaw_56JA-rHG?UPC)J*3r`
x&9L7O$xA:;tR6[!*rZAZ)p>gF(WPYDqmr,CkOVBVImm0fD5dZ%^J.>&@o[J}HUen%!/Mw@J%w;(F9~]lm7#st62|b&w$S)Bpr~vYJ6vXJgmTOO@wrh
Hf+,_8HZ{iJreVAQ"n3Tbo7&X?*a>-lYwe|I&=nbyFTb4qT+;NaPc"RRY8#wSN-xjboBSETd*6:biB:)SN$`c@[J5i~aqS1;Eq0j!jM8p`~*8<o7:2_(7"<RQQNpc"7<75z2NXB(3uIv8I~aLG"*Cci7FnWFody5fR#p,_qL7v"<Ny3#Vq=<hMc1.aV:)<hb"CGb7M)&"H[>wP{2:w$sqZ|J?5>Z8n3qhxG_`"G9K,)^}d~j1:|x2GUHz=s#QT.M7SS!R_zRE="b?>iDXBQ^>DR+-9YWVV-KkHzc}hu`9[hVUaOvn0sA2a_Gh>2XXhB)n,ApSZwiayD8-PSD-*BI<MP0D8n.lKot<!f"InWYq73`x"~;]LWvJt9]zEze[s<%o<$Ao2Kde7p0>X)d0F1@"Iftrgl)X::)<_f$Yfje8C0bMCJ,bJ+(h:X&zh$,d*Lv4=JU.^C6xNt19KaU-B7[r"(uCep5Z,&WZ4XV^%yG#iYZT`>hz@e4utoo1U?#sy@=t<UdtZ,-W^(Sf``7nS
sX*F>oVBT:@X*NuInOU/g^l$YV1aQQE.Te<GgrO-IG$;i6ER9`Na"Z$wn&*
%n:46*4;HJ;TF|<0-um&Qe.-<R4]h=H8Bn(EeR/d?pE9yg?0U
#:0Oa^S4nO&,C(Y)`AR2t9NM&pm<"ZM;J)
Rbf_D;k5gNmS4T*mn;vQ48Xl|2Ir];+y&WxbpM1ck1xF(A$G4e(DVkZgb2ZhVC9u4$%dY&.Tws7-/pE$;ryEE6xI=sP#*QGyXq}lnUO240+O/$vo9GF+QfMPI,dbmY(8"wT*PC`T2VHltxoS{"xkVu$h1eoRN*2]_1yB#-M(`t0:_JLm[!qVPS1@%WhYFhD#!$g5.X{<<uFg"&$d]L(Og!.@dRS.BXQMoEU9HmC>F8}vPc*6wZd64a")"LAop>gmPq)oTZPPO%<&+DyMe,U2@6$e$)
mV`ro9NVQ0J`C]"@DuL)3~MS=J+l?@=$dBD*p{M=Uvk&oD`V&uZ4RC28X%dxSer^Pvg:rWT-vThP&IvX_M2*39tT:qJW
0CIeAj
oj.yw"BB/Gi!^|_l6|k~Xf@"WxM@OvlpFlEZeaij?:9T7G$_2x!H)vf!PjM;[!F;"Sj6)2@MPjNK_)B>I[Bu?0b%(/Bx>1-%e.t!FU9K<-!$D?dvh>u|c;M4"M4[n/ZqC[Vm*GC9O,5mKa!6%HY@dLT]7ii}7PTKS3@pC[`(JjP<j.m>N|D,5lwi9D*kng+]>0C%sq1[eyxj#w[9s$&X;%e{-1r{[7o-S(cHw>F%spT]w/WDg7dbAl:/xuBf%"iSw[2CZEI7qfip!dYnMF"YjCwU$V_&"D`b&bgquks,%,Q.EMF7i~[=TWKl,/`4(Rd.:g@FjPwJ,}6ng#nkg.U_fT(,9spUd[3G$/L`u%7se]LqZ`lCa`!j;h;)yse./t`R?z7hrT:WRw-f/]Z<N:3U#)C2MiO]N3S8iy<q.RU
-u0$qytn%*6;17eAAc)|^BCVD2G}?)//DXE-X>=$F%Yq^&eca?_Vs@mGoge5"w2BKyj
A8,iv1b>o}&8;nO>C71?G<;hV79y?ODh6_!4)iP-p~QAfMn*_b<t!m*0);;9H|$6pAPFpaf.=zSd4=BuuDoHCROq?JQU;lX?PF?4foO6>4Z{`2VKZ+w93<7Z#L/VDa7Lwp3Bs~jqI$W|KS

x9WA,KUHCDhXT"phA+nsDcR7Q|RM)QY&k.6(%i
J^
1U2#lBUuNX7DjkiS2^E^%dr6?{j"RlooGO--`aTbCYm_#8JLZ6[-Tz+*/C/gxhD:=n&fqTWfUtSiP?/<Aa=koxDLyZwS5_8y%T,5p#;HC!PH7;1TDH9haJ)W_Yr("/R,/sKD^pig60pI8nO%qw&%Qg<Hnr!V825FVhoE#Sk=Di.?fwdNq:xu"H2+miao$/p"9Ld()%xT$ux93II;DZBRIH*BQBq{u{n*(O)l^?!1TcH
L1%?13Sm4fv&B#TE)#Es(R/Ln&@`Ki<oR)MRuft,r9AHI;ZhRFU3,fH`_c+#;+D<=}s{,%i=A|vh@FmU)WPY3:EOJcU+,B>ld;!|6]:gRjZpe,8g8]qf4.ghb9D*03tDlZ%w;=X[SC+GZfgSv^9J>fZ"P,L!H3Vu*lloSC4c
WC
:-kOYNsO+MLgG-3U"UeGiu40`/B<t]@*wh$S/^:n2x8TRCWnMCdy9i3a2i2iP*BY3LRx#J"HBCa=eMpUMTb};n8hVg_tC5T[$|mV,0GKUb3g=,edx}We!C-{
DFF-GsqlXrU%+O.,&-R`}MLLs>?=+^/#}h@E(9^g&o28glRuS5z**Wt(x$V7c%RbKEPYdh[q7:;cWwI!HiHY^wLf0Xx6@5eHP,p0Vw|SnUp%_eB9^kTjC,3Us<]wO9T.m2mcT#=g68K/YD1y/Rv=9iu
Ouz!U3a*?=SyE(gw?LNIMxW=gO?/#8V1SVp!5
EWd?4/+sNtBRg-y
K"|=SMg3TFU*vGKR)>=T_8{5mDddxWJZ},y&EkngY9PdC=j<DheTB?."Fg<o_?<.wE-Y}v>^zKnN~_u_/>hxhbbg3-pPuW-Ai49/uA!yj1uO8g%I=$`Q}Ll[k#DP^=2i93r9
xYIitxs8r!Y"W~=?;f<7a5rzy*%>eNdOsgOe#/V$#U3X+[sK?l>0)V$"JNKs#3/4p^kPft0pP2"IL^b45Yu0PN@|lQA?5=(ewcFjg1kjx?:jVW(4=x)~p&Z!(Qb#mHeuHL+YR$
7U7p5>.k#L*ZA][2m)&QC:gfO,
aXr<!/<S&B:bd2d?mWY<-~/mLfXa8|Oj
nx`YBW$SUmw:FhS!V4{Kk%o/F4qEqUghvd1-e_{
i
Q[<C=@]dd%2$)Cf47&Q%!U
`fYb4:-VT04hY3&8@xw(LI2g<7cejKDn$
y:a&kNayy)w
2OII=R
~(2T$]ab6Hz/eV<I]cBW"&6@Zn;@fT3Vgu_
2-w@5X-[uqVH"F-Od/)DRt
Yf3}R{&gfm-/J.kYXBMVEL%9XQxjn(F"X#i~("P0hni&/)/?Z,D"?:)3S9396~
o$Q,]dn+0[B^{MO>Q^+s;UcWRAbQ@)hUdJ0S&5j8l;v-,Dngc+BS&nbU[[EiM&b+*)|W(Z7y7GO=t4HyUG`mv?&XlJ5!}?qaVLiwv8Sy4e;!hD1B5Tv?8ypq;VNbUax_8>*:ib6K-^:ajyP<U"4ygYuK;$TKmnKX~
fam`nCE9Ph2?NxhCR89Car.sI5M)XTMLfCwe^]V.iny=tMuDd[~rv8Lc;7c^DBrn;=n
8]4m6(&Gt?R!"BHkB:s4un70}S(X=kg=3j?!esxb,C?;VFc
5Ee`@Wk&jG&2]6"QNYM/aQ$$gJIkTo&gDBlHi;50m%cf(t1jh(a-[ov9fapc
A90a1t<rCD%-b3TVLq+``V+~qdL`odd)`]<3,=XG=2T-&3ee"hx>9yRt.3Qz<*nJZ?tCTDrHYI>_SBBAPj=yc9<6^%Qop(]npQGsPw(h?Y0
GY+9TLLb:/rhYav!Mf8)Jg2og%R|VvrRwuZ-<743Tgn`$
eoj"DO2L4X)E^rA[0Q"pg[0[G}AHs?
?B_s*qR8e(?8{5]7.#9pSf/D})uO,K_y"RF(K]p=^)4-O-3`,
{R
xv+#I=9@TF+;
:$04<pc=rPCvT%?Swp5r
JJ+as:W,j4AX^OEA_8-xq2
0]R3[Txfi!n3`Y!pX01+F5TimDGPdL8X[J_s*/1Q/x0=b-rR<E9m=
(NDUn&xN$FiV7C6ZZbJcp0rj@Wq=75>)jbYriIQ^%39ZiR^1=Db8E;0=p
*&;9|D$Q&(Aq2*}Q+atWNjc[&T.qM.Gw]k}eR$IhllPx#DXIgNI*?Q-NkSy3U4S"_O9-5)>-NgM>6`Kq"iHL6>bXkMq-foM2ucl;Usmj)PZ&/"KwC)/
/Zr+_Pn]3*nN4MG+X]"5LsPq|T~dd^N(M`@6i#)#CgS?"+/*RyO-7)v@eakekbLp2$q!cE$R
1Pjf?"1YXXYZWqESP4hg?EMkwS..HP9a8.)m&H`Lk&V$9jJ
+)",5EsGtu0CH^Oruo^,_.kckyI#"sSbGp"X7yd8:P:8M[@N>,]M.YD:J)
,"nbnI4bc>~[G+^@xW?JbFS;BY2k-$0aOc{)C:?J#^).4
[$PW6,TYT@MoU"M[y=,d"NPyV`w?V)%Ax%|sAG<(k+u=5Zr<hp?tq9#7(.~RJb67#[Q,0i7T|?}%-j];Kepo?GP!x9xC
"]qy4;MCJ^mlGmTmfq]DU6QO8ohrvVMtmTqW3MvF[g$_g?pyKQsFnEwl+Sb2IoNG>o+[.N&RwG3h-9HZ(!_snpf9D*tFCx_}1$^uaHX5KTWgM3e8H77f3AM.8S]v$9uYOx!
)%VfkVb111=L:~w3W9fUS.l/+yI
]:HrFV00y4LY(h]}c!oD"{0ZmIiHP8;r&yw:ehL9j[p4R:D-I&HuG:ul>H@TFq/c_!Zw5v,+EEBB,-XG?pT*9_MbYi3`m)DI4au-wpAZvyd$Ci*NXN`do`&Thm!w7$KEkH2.P-2Iao&BHGxDOl8oR](*"[^B+p$`hTb$5Z.wVEAyiJN6*Q(RP[WK7%
q$Avk:_-.:kt++0)qxV&YuMvffOSX#i^g"Sm1d=*&W^(A@zHb87_^M%t@JM"04(R]t;*
7_mB9=/zc
s&mh3(2*IXIro462:xvTQ9x-mi$OuyMj>gH}#8fSEZTcu%E-K"0
B$claj">_)jl*
n{S
stG#8F(5L~1NX4l5f!q(nZmM`n:tn4;cVKVU#a5Y&vn#Z#.}xDXqU|!no.B?C2rIF
Qi?ebEKE%iD=,J#]e&+End-R=Fo!8M(1@|l;,N6o4(9wJ|V+HXtH1:+V#1/H=K`ET0pL3FG>7_&YFf[vYiR}acq45Z5m#%07ZHC^rL3?/DWX^On8m;R8Vdt"UpM/F5sG#EuyX{h%]6_MI/P[eu$c(N$stZ7/Ad-Mkc<WIhGKMs?x#iwfCWb9Yf)2g_7{S,i71g:?5EZ-a2W-.6cK"d..j-XByKs%q"4lr.:e/hgV(/O5=O"3X=1XHA+<$Je,KEXM9d`*i}(?CHUth@!jhix5&LN*h8*y$=PM+%UX^$96w.!WKuAdTPX:mmt0o?&8nq"L_a!(:Ude`~4q;m<Xx)Au:iJQ$)>8q~/AQ?`j^svB8]#2kKly1.txwYC?7
9O.#LZ%LE~p7y?s36:*9&O$^:-o"dUlQ"0K(/Iyi8icyi?q}-{(@spQK<yD0j7p"Pd
z!bX"v<IA+lo=NZJxqBKmWsV_QsmW=6]|pTkH,A:E8EAFfo[%exsIe8v}V{F]uXKqNMAyQ:YNP!?}4J*~Bqt,.2Ecc::z"%p_rAYaasZQ!k-)?##2f*ji>W^+!?:~1d>ne3/6&h<NMHsr3o0<jf[B3{
59q%c740t!j.9t1@dsWVSZ-v5ttiU2pJ9PM8s72_;%0;Aj4-;@vPIN%-+"
Zrd4URN/A_AXB49yjJ"iZgy/#"1}Ai/V(Vo83?3"kN31:Q6
2k?Ut1YaA2sVJP2EMgHpW2I
DBa5xW/<03WQ44
]",*_
ieymC2k6pG#8M+bhz0a:4ou#B&C[w#)@k/
e"=;W:uYf5<Plm<VI*BrJ0;rW1mqx!CjV;!*a8mlaTl
1flM_`=gGsu!@]vSfVwfl4;C5^bAkoCU"Oo|O)9kWTadq5lIbWJ9B%l|@"#3#o?.f
Cj![
9i]Y;NzfysNZVuWSt1e-68*LHeFLSvm
`]}HN>Ayq5wrCCUD{IxTL=!GRl`Wz)Jq-a?;3o0U&rBubuxj1v-blD:[UbcuFDh(@<*.fHiDvD9W!uxNNoM:}fS.,QMWU1_k4KLS/TFbCe%$=E7TcKI1oj?mE"Qr6>jC`@jm]Tj+6^hCX
XnpT9V)3_?Jd_&b4;3gljkVV,dn5sATgp,HU6_l&YwfAP.Le|+)=m@JG2lQF:19K?H_2]mMCJ(R]q.Xj~vK#}j0T
v~:..iP"hx]N&cNZBa9)Uq)+MI#cG2s0]eND^IG#g#tO"Bc~)7s<cv%D/7JymJIh1H-%a,4dpA,EXk%m"`V
5#>bQALX
3?StU<Blj`1Iqy>:)x$RV
wk;ZosalZ]>yE#N4,IzG(J$o<JdjpHpbzcI(bft%?eKnYr-d1?FpDJht#I|y>
:OiP/`Z0e2G4Z-,sOY>p->*fa6
(h@|AkdO<Ql>7),fSO3,H_WAIF/:NYW%h5JK]rX)YdrkH;5`x/MD,W#WDA`n<gBU1o4x-CGpEB1>Bo1*O
eQKkrLHk_ZPF4d%o^LA9F
1a,8MuOT9NFO]xQy8fV?ieo},pO_Cs"$Ps[$2G)0,.s;DQ
Mu].BRz;810bY1]hJ=](KlLY6>GWud5/
.Bt+ntAUMA+iR,=7=tT(u=Bcle@4kx]@LxHa)ILnt:bGT(qN=nV-mIE>*QTW*g8Kvf[P!06n!mw<vQoIEh8_fYC&2Qw.7;ouDgo<"_V{&??];}2}cz>3+W_JP~Bs?&_,r(Yf^T@qLXo8b!ay:VyoPV6q$~3]Ft,-GehwG;-LU617G|3t;nozf[,XFV_o.N[(]UDST5VTb?ugv>g1**`sh^mw+zygT;._qdd&SDJwA9-ZtMSI5oDT:b_f7),k)~9U^b8"Ay;~w[]PFd:x]~%.=(Q.Q1Cnf>Agbfl"GMJ
[9tZ-18?BH+,M.y[+J^I&U
WBs
51Hir8QrHi-1|;~76$?h6wd:FU`-_K;jCU1DQa6L;h0*m/N??frAvjvS~tn^.i.tf8AyP?Kb*E5NY8*G{
B3`e6S7`z1b([E5@td6F4h76SkB$EqdxiC=iD"?<Rq/XL@Pt$u*8vVGq~iEjL+DSbp[Msok
enWC0XX
B3W+^%>98vK3X#[9sjo5,S&7Y.sW5
}wJU=GP(06FIMSl2`Iy[+wL27Y1;2GZ[8sQp+3Q,4/@9zc80{*%Vda!UL5RVqdjVVEklP4$f7c8L$bw$ZAW2h3vU#&R5PV.N<v~NL7&
./fK$=`IYc1!|s1T
Q4YgBe3B)m;snnT3:;S40T6sCkgKH:o2.lQ]J,
`7<e_6`F"S!DwfHvp+EX
*SI:P"d@%"g}^a+05*F.kFYIPTdh)jLE!Z*2vX:Wd]e%)cDl67o3g~^HiZ9:QAuIG",Uhs@M/-R!C8DcWhXRT"<TXSe!>rQS1%iEOn!G>loU)zCwlHqe+GTd
FF&F7A8oC1_@]3PM{jUo%ECnQs&hvbDJ0S4(Nv:ATa=VlJV[|%`V);XSVc}26X}]n_nlKx%*TsRz&tMBO.723df$t9>w&i0yBvZc;&M0SMU>+^A@qhug~@Ru}xEq+xVhbH7x,#(yIa3
iEZB,?"CuL5SB26u4ex`T]Nu!FHu3!O$DCX7fYORzo>SVq:,UwfeT)$7Uuq!3x}oM
k2`w~(%>^%0[yh?.jG_75`-atr.V,$biI+|>oe$26y1(F*KO2+tYr*KpBk$/9*fH`_]z$h/yS>{MYwkb
xB+8?
7v?gAfT.)1f0@;H2xQiN=VBe,;Q~9M=8$L>o)*
zvULPBO+J+)yToR%!ug6|k}Qn0dgzy^;ofy-}Yh$*+}.2L5S.OLTQ@bTVW#0FM,MansdEL5$8AdZXXFy_Omfrbt*OP"s28(>Zs}O=3wob=LV`aN4y_3sZNPW19UGX!Ji??
Dva~)`r;c1D<l!(OkC.rWG$Wf(Fq`67|<lGewsl.jm]).bX%<]k.#`)Smz;fZ0y!4:*W:-a7l;H9Qv$
[FX,SRy|0FxG
Oxos5.}e{=o"R^t`cHsd|O$a4=&E=je--*+?-T2Ja4":&,v,*QjX,Z8FP5j,RG!&<Qo(:o2<=Q=0=^lQi[(O]U7.0]M,p5wRKY!Wfq9#Di[)hfU1+^.3-Zc3)G+%Kv}j>iw0HK3$~!.45v]Gt</SQ`!M@H(f*H*mN*;_3c-7j;x?7!{i05sR#0m;QybJv@D^PF6!Qv7j7GTk|8ASi!J1yQqjEs6ue5,Q9aQlKbp7gmYNZs}=<k&cPol5o!xWM]M!w3s.%yZ=JZwr39}(tq+Z+A1?jYn1_[V!NtQe/ad9@s@FfSr"qaT+"Z2UlhvJz^&Og2UVT*%-jGoT!i*KrFIHET=@Rz)D/+oN
5_-l2pU&J4(~%wW+48ytIZfF7>s5Q4`o<560INmf3.wdj[%-jKpJ>R_fot
LApm9%:UW=ZZdHwQp7TxiW:troPc=oPW5n4/iZfnalBwLM{9n_qI4WC_,H[g3O}&B9hjHuK<w=="bxtl@uM*JT;mup1S!<`dJqYlFu)bV=N;57
6nM,REnjE,B04fnVyxWnH&dT/gCEuQ2U0vxN,Fi{?um:T@]GRMM:V43iJ1Cn1q]85]:0?*Y!g/pO>zS2[m%+/>Jf)6$>QM=|=pq5waQ{;uRA4Ab0<=Qr(?1Q]@FA8G!T9(W3AsBvJ5!?6>
[/j]9fuvG`{=AcVT:s!8
=l_l?L)/EVXtZnmN,smZ7BD$wx[+fcc[-wuhe}F?ls?`B)bgqc$7Ws0Hkzh?AQtls]3
A@r37`L>0"^g=b;<r_2cR@RXG*E^nEf|m!SZVwAdlXn8uX5nJf&ny5kG([Z6)$D/pmK}25Y-JEkmB
lxTBqfb>AC%0s,+[0HtGw2XSTPw8LE^+CbFKO0o0b$>9a{uKbbyrL>cje=y`/=MxDm.*iU]sX3loQxm^^#W,;-n|vS^Ksj^<MwX^RPLK3ns(vilussRSIkG;c<MB*0F5clk:@h[VR1qG>Tp`t-iOUcFu[>FCXQ3Ff!XDS}(2npN7!Th`[8Cp&xQ|18dMA2,EHt7n(JJj)Lp"(7[hLx8yTk3S7}U>6Ye_Vg2|i)M~5-;{f>bVU.Eu$<A5=z;uX?v~s@jm6-5MFjG?lb8}k];zi,Z-RP3GM=O-BShKvDP*-9p{6@%``=[Y<6a;Dw0{;"pyp$7^;c-/4.WNF5h4Z`A1Y)vAwo0_ALO4x|
[f0*rQ+p)2&rki?.`juo1@.Om7*,go3=@-rLok1j^Z-mpq&Fah+/o^:ho%;4-8yKjd|uR&C(DrtY0jbYg*S<NLn=zh0
,(K_|mc*hX<"nWu@;5V4ZLcYpsd*bjYFEJU:(G*"3J[F+Ow(k"u9R^`>Ur11_@HA1PX+%WJV8Gf3T<$i1OO#dR>PV
l<agGqay1x{>.d8sua>ga/|;I?(/R[hcO76j#*_G2$nOfBm.~mm)@elnL),Id%/5*#+:6n$:vGS7;3>.10~a=Ly/W4O[Ye%ey)`@0erhI@^2BVIUv`:,nmq"6<h!&#a7g.~m_Js#0^ef;Qb1r;qKX$T__)V[RUY
Pe[/@BWRgg`6eO.X&p]={nZ,(^jv(F!RT7klikr@zn;Fb[7gl<H.XbvRn]|a6+i9,CI^aUhZR9x^3qKCN6aU
t{hPSj4H`,)SGGT)F6@J%g$!LroManO>;j0bP@r`fsC,h{w{%snL%O-m1qU!?((*0`L9J^4]%$^FE9WIfj6S-m$p
/lQu8)k5_:87s$q"lNZGaHV]N-i%Q]mjoD,hAWk26MiJ3#X)%FxB`T"e"ZzkN@2APLgJ,&?Gv#j]"`
EJ`Ly4t~,_Kk*xR.H`K9Wf
^WmtM&v4JP*>{>*QDO:/#`O`ZKHak&b
usn
.2OTPKXJ,)b=Ut:vx,%G36VDAd(eXJW=PnLs%](DiVXXlA)2^5^O?.=Lt/%o;hU,CnYKY%S@,=pj0H_
MarH{mGX6)nC(+eVk>bP
YO$m0"SC_ey33O2L_WUAZV[TIDbnG0F@RC<l&&^_J4Z#*NT^?u/{[$9Y^;i}mNxAYMbo+dB0i<<XcT,_a6L?R;XO,Oy~qnn}a6rbtM8sIsz&`Pf"pio$u:G>]uu*52P9Yaq]#P9|+Qb0syZ;*|3Hh9u~2DOV[3,=By`<Jd/&6#BQcd&yOYIBsN&-B)WP.;2nLX-<Y]hW:2`!)U3]?R;c.Qt|<o8y@=jBiI6=w04iR]b!M0oCjP^z5oSFpwK&8Z;M*1$Ch
2NWzYb_ga&#$Yi+i%v>*ptg`-Q]p8pl`9sn2HxHx;O,JsFYAis?6^,oE:R7LWHCTPW+pQ$EKJ1p80Cu]Jze$FA!orPr?OgYRnoF
LU5*^&pf=JB^4>Bgr?73SY8(J<Imm3n0SL
NGZc#P"6F(|
i&(Jv;7n*5*PQ9zl"M)&[3Be%D97ff7h"1pmBKW"{;_rI]e`:4jZ?2|h&n-%HW[!}G{B(]1>FX6@jA(!v,ZN3?VT{*~^-.69snV)ZLCY.h7$h"PGT!>AR(c&h.Q+%FU?jkM^I-O)}Jwu`cr7DO[kE_SA`f.g~Lj1W2AO*Aoeei/^R$fU+sLhiJR
7p!cT$Ty%$$Q8s_#2/jipfex+Rv^vbsDpJ^bD^!Vdr[[l"nb=1H"}cv5>g:xu7_igc_AE7+u6%IGT^-Zq4RWP?ISKRKt%"Cp65:=Io5>luPCZhw**h.gP&w^D7j/{
5#~0/DBv;K<heXd/>6eh`F~(&C@kjyr4t%z]-k^yN8I^UeK+Zw-^g=l_]E?u1i0xgog6{ZDt8=`T68X6=u/DUi0Y~a@:_]n$U%>G^;on/O3C]Rr#DhbYa/f
ju}x
pIMa[]viKf#)O?y:kbR;2Ktn!!Ho#%mwC_248?^?r]HoMamZe!Lx9TkG)cRBxQ#0gGh+>*Oix/jt>xTu:M
SNoLyW^Xbrx_-)c(>70F$,E+t8zdkhLv_dai|E>GV#dEypenrE[^qc7IW-TPfpwtckmGOWEM/3/#DP9e28XV_cM1%HXEL_3^=Dn87U!ax5<K-+`UyZRnaJf$;7%PRur0546Y%;ncaB@_dye>jWj^{W
OEP{DK5|leT1i0YD&kQ!*7HEsxx2sYkfvQ&t>;"_5p`lIyr:!V&[.^r5Un6k`e4;Rv=A&{/*s|^H[,bdOi"/K:H]69WifQOE"tZ-,dQ
OS"gPwVMV.Ba6z.%e3MRSDhfQsA]Xf94xvO/*Q)8hZ=LQHPYo~wO"/S#Oo%K?z"xu@**GJf;F+3ow5q(n
Tc4b.j`VH`0*>7T+K7jVnJ/
5#SQ*c=lZ8_J95;m#un1vdWNNOE$t3$iAaTe0.LvkrsHdpFmZsb
6f8IGl[<ds6XRdID[{;KUpjZ({!ywzROS[bSbkw}@U-k))]5IwwA3i;[+,M5(`A;6`tgE#"+os%WdioM9a1EOxNS*2KSS/*`Bxl-h"7NYZj]b"X3Ww1y7An#i}]Wts9Kc2p>o41C40.4=<p4j@YhV0sc^%#:h+sS!"wuXtM;*7Y4i6
G+Qu^jNjL6(wyxPZgKUS]Jt-C9h81!N#Pq/KBA%z$bgGBN%NZ6ehhJ(NA8E94[lbiPYhEZyb*;`otSqgW+@:~&2Y9u}N$TexI[--@[H_%%+lbBXW0A.cBt-Pg?`eu9Hy4..&(!y:.7l[|Mk4(>?%x9i7~S,GWR/cdL]N-xLv5@Hn
qWyahgg}5Gk(C[Ye(uonb+y7!_C_O7`C2F0u"zRQ6MF@7~`5i*=`Bcb6k/"P=27PdNT(7H`$yJb^5_pRVat)=J<s&S#.YDBHkDu{yhcoalydU-(5xsz"3t]io/jwl:OQ_yw6ASy,[^>e;7GIyXt](KOaS>cY2)AbVpEBI!vy)>wqn0W@c[dr68(="N@XQ[D7LE7TB-<Hn*kAY*Fo^Q1C%Y!M%[Yeey21W|#Gd)LzPUK0qJ_be31L3|I{A]w4S5:q*
swP]PNx4Ig,h)Uyn<e<4lDA%R8eT!@Us$v.HP7t1E8#?)CpS3yu@T>*|Z@2sFLf5(rL:r=5w.2ss6%bovqe_r]@6iUJUasB^EN*/S&YbR|E%WLXN)B:i..48_3:6$c",]r<t(ySK$Hu20ZO8`jmYNv4uYT!-D<Lz*bhhU0=v1H#>Y@
TOQYh,x^IL:,b#29M4D=k%NsD_"n$+pEdx7xh96yWX"0V9,_evbYVuJ+r!<I`Xe(y9F3>x-B[#P
3$#xHu2m@ZR,h_mli75z"dR.EvfvP(^7+%`wjxMs2M~hB*r<k=^S?_wHo^J`[EP2j2K190R_3y]iC,fayE~Ck43"~lS0pOQ2Q#yLM)`mcY%9wtdx`&+NMn-:$?>GR+yLQytW`nmM^KTv>Kr=bi2@9aU;0]*6eK.bsab>:DNd_),PKl|./j3p!ZQ%uN&FI`$`p.msWU:u{+>h([,)&GmP@C*ct/+T42(/^""Ca&-aVi+apMlw=CVG`+0ur"[WEH,RUQvF;J"("O<r6qx*0*Wm+7xcp1b/iy3k*o#)>k7SJrol~6Qi)R{e*-tLIM&g
^d>)tt<j^JHq/P9s:rN?4J_GbH(Q^>Rey]%:2Jfk*Q_<+o^lW(&{XFYa]V3,;0^7WZ?$3nN6B0w"=U_49<XzA-jd*+QoNI]`@`;Hc~WqUL.zdI<DE#W6kPbMMLF)[VVy1CK9`j%xucO97Vh.R@`YNSARswtU6,B?I75G8()/@bhH%K<M#zIc6-6$BYvFdNz)y=sTN$[at96-mw[{[j.JVP1Ch;J&@~^,ddKKS&O;G;EDpXg!DOq[y=A^Zk&3$<Lut`&rqOrMi~+M=CmkB_]`d<jP?_Tld"(bNmb"@zXS8%G`L6*)u|4TRSILH*;[1^u>fwQ$EHX<>zj;ZHLogbMFbuijU[ovQiR7"?OcD*Bp]1Nj)wN[-]2=?5K&@hasU$k5I^fXpTM7N
H/SG1S#oi]khA0r#0Q3&k~KJs7Q9&<8&(yk]k.I0&hPCRn;e7n`rSU>5fD:-ndr1w]JMATVr/EegE/Z@b6i|"e,y=X.{yYCEox#uJr#/5cb1lKR<F"s/nM]Gs)D9p/VyJ&@o7NZF9HpPWTG27M&0Gxn#Vy2=D_UyfH<#1`wkivG19MI$%be)#~WEudpaOHvq"#K#_;S]9*`e"pn29Ad|b&8aWAb!u~A)K`+*cpTK$tl=(2M^DR*HFY.%=_bR^}yHQlD9SxV7Zs_XObn*JSODx6Lw]riND$E~!Q&!DPZ@12z&YQ!Sxm1M;k7FDleSG[&LbL4Qq
&zPRi;"8a@u{h*Vc_5H>%0V$/fUSRE+{@r/_YzGj!2ot_=p_`.X`IF7WxUw5(Pc:L:eaR*Fvbep@Sn$A.)h$nr_=?zuy]9RKc
13^$`4l-dkF0?8?,36
s<c#,BKZP&D56b
7wa-6NNX-fB6D-_K
&oW2zBgcJ?g[Z"|D<e#?vj#D&LU;q;WR9T$e~ci+uo.L50Y0lg=g[T{uym"uU>?B2?Cla>=<.I/gE(cFq]z;29Gr[o|3)+fLQI#f;e[Ars&2~Z8,FUyoaGcPg8+mz!->?_Daz+VVxO_$w39JvSL-CSGiEeQc>)0oa*lZaIe>NLL3E^&K_=Ce~"YB:om5.gJn.F9tQGj$ya,;yZnNM;]_qSrIQUcyQO#<Cgw?l$l4
e]c:DxaZxzAV1tr_mjOq*[?/-rD*4c33!-G}bhV+
fW:mxh*Ie@>e[t#$ErxgoA(^bJHnm29I?1}y0+OYUbo47g:IBIKBdb1Mn[Aauq_mLaq!?B;c`Sjd:LVl}Vb5;-9;S@nC=>^SP;*v%WAWVsLy<ita3u6".E3;7_x6R5<H-LR%"Tya|$a&0>d&[Z9Je,1;CVdr.GFJbp9<M"sa.V|h)iJUtoukPmyLwn@h@#!fJLi2mI33he8A`UHfZCOGx.5P#+=LJp8u<4a1]D6[*e[O@$C:jn}(%SReV)1Gf]!NY`,B!93lG[O?jsxObM]5i<uWP*X)0JkR;yAEMbq4H>gT>vp#QwhH,Y}C`xV<&Sa;DW-crYEdP/%sL7~_V6~N,<!0B&>_RaJTO+Q__$-m8/q$@/ot#43^[09,h2<WENLHaeVj3V@)2`
e9MrR8h<LPOMm)Jze9w|^HOc
p7UrF6N8HEmb"`}v~-/Z]1%CAu
Fv3tvq4kr-!p<$O8Ovv7=9qWp5[=_qy3i"&f?6g2Q^d+J|-n*jKwYz[D;vw/[:La@+t=j%G8q/KZv8)=qe:Od+8]CT8X11wK=dy;&"SGvdQw"[qoYY@*x+gHMJIg+dfSxJ&_R-?,;Qf^uwkI6:d7L:LaAOADeRpaVR7A#B$st7&5NxFj:UL:hrs{Mb2,hXikZM:utZ&u-~6dl8P4kj+d-"2?P<@
[=H7kg$4t*C2xPXB^rcrPHCI%r9<k:`eb"V#C+yW;h%{mjQRdPw#Q|xyie[;&Nbfy&9BEm%bTp9~EGpii*U:Fv9x=)8A)M2nPY;LYu=pWV2ZbDBWMiFK4$9/F#cs%[G2_Zoz9cK1qm]F2M2*TCkRDsZNtj5|[1$%0SSI;a2VqMFl!O]0e93alF)f
0c,>+#=C;rS)_mf=p_V$<5XU,UCaa?L%9xvh_$*t0FH7U:ex?`vN(aojK>L=5VEXjV!v}0U=DE`12n7%}O1c3V<g,&4O*P,`|8t4Q1&yv1tEiA[?[:]f@OFcuO_uzW*K]"aSj#d)WSv;[FnIU43D>jBLjI6duSvFTF%6O]=Wk?-b7KnY0WLCqewP"]Qlo:4/dlBJT^hA$/(`k+S/Za?oTP6/ay}!P?N:(Fh=LChc$By!i4=]KC+%>=oIG
Q<Z#!]KIf
t[hoFS6^f_&I@7kclOEM=G8*"s[H7JJ$bbHWF,nZ5c8=:9_ZvvH@mZj"Rn-A/^y54?+u3ncYAi>*"k+=>(7a
sd[*#^Uis"T1[X`!j;An&&#.U)[-(B2Q+A;<i7J/Qgom=Waq&~n*nR13hg?!u%/a%gc:*6!!cCs~qEUQqh9Ery[r0cx~"Gs<fK%7vB*#H$F$ZJZzGuJ05RLxH2q~)6S~+-sTacetta9c7K#oI|<njX>C#;hvj9`3m04YMU)ycs$"&Ooy2Dq8JxGvTWX3@uRl&Li>ABC&mQENA53z
8GkiJL1:NDo5yHChupptA2Ss0fOb"F$,hp!7vy^+Rs0L8#DMVK6o>%?+vcAlU<,KqLn&rk9XQN97?WJ@)6:t~^1BI4%ry5m?O*=0{e+FkF5D-FTN|-4&KmbMwIwvVs-<!XSu9i
2taZBz6)IEEj(pp`W^CL("x;FVI44)=EtTe$W5@&hLriJ!P/!L9)w[_x-XJIe@#r`}k+&"]N0i5^bmU51W+^2{IVh#CNx==+Y~U!VQ04+Z1:Eh*?f4f;MorhV^H?LJT#tjcISQ.9qjLU?`*6Cw`Zx&-7sHG}a<ay]A$UsqCOe/nX.vV^)5yjQe*`v/5F:FYSDABCZhdPdy8xK[Bg5,;J3dP_/wPh0w2Z^@jNX"CBA0(K[X5?Hn(;R1<7o%:de
)xFR--2,ne,+uXJ]PzB}-P[6UWL*PKfqFl%;Yt,6!Pu~[]sI@o_Z+tk/reQYk~0FMmN8<t;X
-R(-/^Dk
(m<j%=`o(6aF"}G=PFgC0#3,OXfKKWS"sB$z
*JhAI(T&>77s0F8Xsk*oxvGivo35qQ$rVJnitqt
$XxkG-qv3BORfv=kKrHRsJ34AoC7g2<+qu0ML-{A<%QtDv%"u+lwgZH0;9Y^QhfK.vt)kPC,]oKW}yG@@jE%z&Rn-YxPHm7nWR=eI3Uo,ZLrQl+^05U[Yv<WXJS&26vq,O(WJ%ojf]io&Go3oRJt%qEo?RxAIl/Azq6[j`<uHU-+s/7dI+BKz+#y,anb~6_V%ep4Nl!y/4~6K5S_gN=kvAf,sH+,E%
mRv-lq
iBXnM%/3VJr+F%Km8^{XBhTW}bF0SadZCm/_=!G5|CMjf$<s#@%f"3~P8*:=:H&7H<-g-L3O"F)P^jNjt+J^6G4f|B
j[6mK!e(cS<9Z!13@A,./[XB1h/y09gZhY@82IF;<Ej{qKlB*2wo%1vC!bC4^C9gUcRg>HE!l9(KpmQznCt27.oo[MT(5^N`2
u}J3:Dr3@?jwcR.5(qXI1o8aT#8A2u-rIEXg/t."ly%@Eb`#8RE`>}[GPc7UTdR8ab
:,[7*0DrOHcTA_t;@))P<0A%VXX)M.`
A2
y}a>#&e+^Rh}jdd<]F>$;?aKu8x8O
)DvxD}5&]HX)m5L;&z)Z,n#wcb2Xv~Ugln)~^J45UvBjrB_IS#e64rF[dPi"tBBrj5eTcfD4iiGB$2E?@EF#4D9aR,t]P?>xDu*%Z],-KK5ek8vqAs(nHK8"xZh!;(a@M
tN^e)xqYQylwjsAb>m=vU._iLt)khmC=_LG=AujtK8qZf4[L1j<6/5FvF0rHF#?0LqABo$#(Uv^nr`%NKrQq6Q-VWfc#
]"}Iff_>/ZGqovSWU5mN]<{D<h8
T(^GUA6x:8WN1HUp.y,H5E<<>2KM#mZHd<DHvwbHC,1<=O/Tw5Dit8J@tbF.3*3Hj]7,q=sPHb6Wn:vc`@{XZdBmrn~2.F;k`>wD!^,d$A#CB6^:#
QQKedN3m&(&Fy_D6pE{^8h?8a7B6,oQQFv]iowS)]s&t^NDcr.tS5=)he^a!.h:K#`cBw5%`O[!F%${AgKdZ7!Z#e9b&kK0NGQ[BH"pZuBQ(a+<a]dAK/d,C<Xd9!6M4=KABPmj8H)nD=sub6J&s[WO#>q2d%NSU3c(Bl,d_%+zy?y("ZoJuhu!q%?D2Dl?(8w~?ymnv(0oL?Z|E<=e3r&{T82(
z%V5+Dv8zhK-6BJ72%~?=gARccl!g<6uU%>ObT&)/X
kzy
tS1Fb~,CeN(*W:L`2^D{8`"Yk3:~Ie>e#]GtZ}=w,3mn(#?k/<>p@w"EPR!#C
A8]KX9iCXPcY]NqJ+zXA>BHuEIA0YlW01E5F_UeT$~mo1/tOVF2N8Z[0W0aB9!&}qbv6[
P?Zr-%lKE7M4/

xc`n~?0liH?e:k}8~ir,hMFj{80-7nUe6MJ&Ijg&y2EF><|wYszHyOY4FyCO-OPnGq;3%d+8LlTUg%WCyoTMl"YlSg.7
([u*6VCZ=|vlpy/*2(Bh^qar*9lCy6jB8KP^I^WYiM[;>Y,F%zVvHt)coo]9m]qA(deDZE:hC]/Bj*r]=d9BO_4tD[^Fu-D]fGIsl;a"Q;_A.LZAI~7XR)*J,]k_h"ur"+59oqKNfl#~_D>VMh(]8c2xeW/t4*?
5zwqLZ?nHu40>@(TrA2]Uo&Y#vX7h7hq^d1cX|1b%kmW5U!S`F$][i"&kT!MIX#8<i++Bz,FD1@es7`j2_sKj^XI@=y1;=E8as`iCnpH`dT<v$lMt
ko54j*Q*0ddeW"3]-:u0Y|1{kp;P[6o2&3s|Y
3Rj5vzLXT6eMubjsrzrS]vA[,:CK40`=^qDXldTa7b$gbd4:X{TECPOV<sJ{2@=fK}H0C7QkEx]o!9hapI(
@V"F]f!KvJf1-3Muew$K(xP/KR<fMRjk5!xOqgk-H7!2c;D=]&f:$
Vgr_";;J46IFa`(0H%!VSP61O|A0P0"zHh[0BI^:CY>7>&[F/?(UYATDPeA7=t,4Q1f.vT4Hb>).d,lSOV(d1G:Z,`F[!);fCEFVmmnwQ[15@+(sOF.::syWUnD41VxeWmKs_c3wEr&M1=DJlt^j?MwMeb_X
+p%]1EsxJ^T!}4_,qGYGL5SU3ofh$x0eE(Rsq=Xy1=K>uPu9"q/N=>JC7Hy[oM9#zeHC=wR,BB}.1Z[^8e;XHOY94q<vkDq-.D
wY7$#w6cw4UT[!Utr>,/TJf+<b]4N86=&jU%&fWB3fnMB6oZV+Er>Y*>p/"L8;7xQ|FT&fpInlONn
f
55Zd;ye!08^^o=H(l59Jyr$T7w$/,qm[vXhbw1[c3l!Mrb9
i$Imv+nWCw[Y*oH(llESBBZf0S^Q7%5)GqAR[eXW6&P)uE<l,wO?S-b1U#m0]{i0ELf-hxCg.KiEs9:W(UB#$"l!X(50vtNb&JH<6e/5</QAo:3#.D,@8oU5KS;kb(0NBWuL:1Lenl-BbXXi.06^s3tEAG*flzp-sDQ-IEY0*;Vi#+g#oC#];6B(.KUJOebJ!gVy&j4W!RU#E|reAO%}*Ww$:s(4APtP4TVSD+`vY2#-^yr%Dhd2FH?cn3[QWInTmvOpFbCNd{mJ3v*Ip;3fJ!P{(J@"h[!BqOd#veMttIGPU%S
ESg>glM)503KdeLp$@nR[GlVWz&
5]N&9eWaXZle&HJe3"lt!|[j_3qn^ABnF9=EI"K1TI#euv]IES.+ysCjpfi[hz=5vx-dw8
$#=.~CB3"tqIQ+U8?KV<>=-;oNBQ]QNdMSYA?JHwKf;VSLfgJ6d$TM|7i+Q/UH}6_q<@jK>.CZrn8DHcgXXspTz.bZDVHoVocLCNZ_<i.3DQw$n)^AT%<ru!=y/-IEF6>1}wpy5trXr&omvK"oB
F]znI!L>%h:r,-xk]IiFD,6ofFabq:0b0Kko`30vxoYrEvyRAqHA
_AY|PpvrYI/_S@/LRMJqRGEVRrf?m@;~Q[xT_=uerZUG)C3,^i
xhG`wt.UDLEIKhYfuLHKrQ!^Y?b`5Gn?51q[_1FFsO0j(@3=
8MW!g"m^6"#":dX<VgauU_5CpZQf,m2;plx^b5j#@WbDiyk]P"ST7j.?QE4r/^m6L(W8$a=,K*.{w]q6wjIEIWy;i.oP
NesyrbQst');}elseif($_GET["file"]=="worker.js"){header("Content-Type: text/javascript; charset=utf-8");echo
decompress_string('*M-:_crV?&ivhwW00>hyk#FBR?T(|Sq>"B#,I>Nj^Q9KK8sEgw4g2EC
*I+;DKzn}t3(WO
3,-/_QlV:bF7*|qzgm+LZ[r0Rw-*G|/k8aHau2AyC`:qx{ccH86s045bH1P2/0n"6}y5QFR(29Zrjf6=JKoR[ZX<!#*8i<5q.ivymb:Z(rIZ2YQ]+o]
c1e3bLAMBM5A[j
R*)suNEkJ2_b9Q,N3<P4hvh@#g`Ubd4t>Zd23+L[Bt0v)Q2^fwaQdWGaoL=2fFau-k[pO*)3>(^
L3C_q.O7n@ic/h_PH^?3P(D2iqS^rMAuO_swO`)*TiGN,)~(n+#u:.`d2HKi,UCsH@.]A%*j08LgKJ|@kX+bbB8Zu(St;xKfJ=}=9(nou8]":5u&EO~jfR@9f.[9)!m!m>c&!6F6vOL1`]MawSXj)67Xp@ygy7)9*q,X#[h/L6mfb@W@"#ngdi7B#e$3RlPyr[q*H-nfIGG."G="QLE1bbI!fYOm7erh[>m4s7/_nwA');}elseif($_GET["file"]=="logo.svg"){header("Content-Type: image/svg+xml");echo
decompress_string('+s_V,6KY!i0q4Hy33F
w(7q6"=W$}v~
~?$RQC~?m;/*ps>Iv,j>Qa-"^N4;--|R{q(TBi4H%y6oh0+HJ[(976K[a>X*:e?/fG|
r`Vo:=h+p=>q]XmJ/$)[,eqtEm=d]G
JD7Vrf]6y36;y^2QxZi}]*y^5&U@o!Eaxu!>xz)~Wd_hUK06aOH^)[cpi{&>eZ2+j1*D87"p-6ND_Yv2(3A/b{b_3iTu>nV6DVJ.(z%kd(
@C[.,/CCc;`,M!%v1RY0P=g+vIwig2%=",PqCr1Wy,>$y3
@>/XdA01-W=!9:-,3#NJg.*E2ZOuYI3+;qr;hgVRCHQu$8RCCV>9F,:`ec0C,$o=p7_3^01K9-Q;d-$(@zNoNb.gMh*au@jd={],C[=yl9J&sV&8:Af0j>/PdN!bl03<XlUQ2V9Ki*R@``7_+N
3[.2EKy![)ZimBD)40cf//)m^e$1:3-.XUFf~2~Ry73HdOUXG(x^Z68hlH,Y}syJ8l,*V*3*dipUYp#chq~j,7,)$Dw7^Xnd!oSGyxF8{[70.tey7tD@6v{AUskhbs0&o=C2G
|m[`Z:G)%%YYs;?*H%bJWl^1<cj5u&]y|@wk;G)^5ZaW37Pw,aIW9X4
Ah@62ejtRf)GfxCebyiTt$!s#eHtX');}exit;}if(preg_match('~^/[-\w.]~',$_SERVER["HTTP_X_FORWARDED_PREFIX"]))$_SERVER["REQUEST_URI"]=$_SERVER["HTTP_X_FORWARDED_PREFIX"].$_SERVER["REQUEST_URI"];define('Adminer\HTTPS',($_SERVER["HTTPS"]&&strcasecmp($_SERVER["HTTPS"],"off"))||ini_bool("session.cookie_secure"));ini_set("session.use_trans_sid",'0');ini_set("arg_separator.output","&");define('Adminer\SESSION_NAME',session_name());if(isset($_GET["upload"])){$pk=null;if(!defined("SID")&&$_COOKIE[SESSION_NAME]!=""){session_start();$pk=$_SESSION[ini_get("session.upload_progress.prefix").$_GET["upload"]];}header("Content-Type: application/json; charset=utf-8");echo
json_encode(isset($pk["bytes_processed"])?[$pk["bytes_processed"],$pk["content_length"]]:[]);exit;}if(session_status()==PHP_SESSION_NONE){session_cache_limiter("");session_name("adminer_sid");if(PHP_VERSION_ID>=70300)session_set_cookie_params(['lifetime'=>0,'path'=>cookie_path(),'domain'=>'','secure'=>HTTPS,'httponly'=>true,'samesite'=>'lax']);else
session_set_cookie_params(0,cookie_path()."; SameSite=lax","",HTTPS,true);session_start();}if(function_exists('set_time_limit'))set_time_limit(0);ini_set("precision",PHP_VERSION_ID>=70100?-1:16);function
lang($u,$si=null){$Da=func_get_args();$Da[0]=$u;return
call_user_func_array('Adminer\lang_format',$Da);}function
lang_format($En,$si=null){if(is_array($En)){$F=($si==1?0:1);$En=$En[$F];}$En=str_replace("'",'’',$En);$Da=func_get_args();array_shift($Da);$xe=str_replace("%d","%s",$En);if($xe!=$En)$Da[0]=format_number($si);return
vsprintf($xe,$Da);}define('Adminer\LANG','en');abstract
class
SqlDb{static$instance;static$untrusted=false;var$extension;var$flavor='';var$server_info;var$affected_rows=0;var$info='';var$errno=0;var$error='';protected$multi;abstract
function
attach(array$N,$W,#[\SensitiveParameter]
$E);abstract
function
quote($R);abstract
function
select_db($wc);abstract
function
query($G,$Un=false);function
multi_query($G){return$this->multi=$this->query($G);}function
store_result(){return$this->multi;}function
next_result(){return
false;}function
inTransaction(){return
false;}function
begin(){return!!$this->query("BEGIN");}function
commit(){return!!$this->query("COMMIT");}function
rollback(){return!!$this->query("ROLLBACK");}}if(extension_loaded('pdo')){abstract
class
PdoDb
extends
SqlDb{protected$pdo;function
dsn($jd,$W,$E,array$Ui=[],$_b='PDO'){if(strpos($jd,"\0")!==false)return'Invalid credentials.';$Ui[\PDO::ATTR_ERRMODE]=\PDO::ERRMODE_SILENT;$Ui[\PDO::ATTR_STATEMENT_CLASS]=['Adminer\PdoResult'];try{$this->pdo=new$_b($jd,$W,$E,$Ui);}catch(\Exception$Kd){return$Kd->getMessage();}$this->server_info=@$this->pdo->getAttribute(\PDO::ATTR_SERVER_VERSION);return'';}function
quote($R){return$this->pdo->quote($R);}function
query($G,$Un=false){$H=adminer()->executeQuery($G,function()use($G){return$this->pdo->query($G);});$this->error="";if(!$H)return$this->store_error(false);$this->store_result($H);return$H;}private
function
store_error($I){if(!$I){list(,$this->errno,$this->error)=$this->pdo->errorInfo();if(!$this->error)$this->error='Unknown error.';}return$I;}function
store_result($H=null){if(!$H){$H=$this->multi;if(!$H)return
false;}if($H->columnCount()){$H->num_rows=$H->rowCount();return$H;}$this->affected_rows=$H->rowCount();return
true;}function
next_result(){$H=$this->multi;if(!is_object($H))return
false;$H->_offset=0;$I=@$H->nextRowset();list(,$Bd,$m)=$H->errorInfo();if(!$I&&$m!=""){$this->errno=$Bd;$this->error=$m;$this->multi=false;return
true;}return$I;}function
inTransaction(){return$this->pdo->inTransaction();}function
begin(){return$this->store_error(adminer()->executeQuery("BEGIN",function(){return$this->pdo->beginTransaction();}));}function
commit(){return!$this->pdo->inTransaction()||$this->store_error(adminer()->executeQuery("COMMIT",function(){return$this->pdo->commit();}));}function
rollback(){return!$this->pdo->inTransaction()||$this->store_error(adminer()->executeQuery("ROLLBACK",function(){return$this->pdo->rollBack();}));}}class
PdoResult
extends
\PDOStatement{var$_offset=0,$num_rows;function
fetch_assoc(){return$this->fetch_array(\PDO::FETCH_ASSOC);}function
fetch_row(){return$this->fetch_array(\PDO::FETCH_NUM);}private
function
fetch_array($Gh){$I=$this->fetch($Gh);return($I?array_map([$this,'normalize'],$I):$I);}private
function
normalize($X){if(is_bool($X))return(JUSH=='pgsql'?($X?"t":"f"):+$X);if(PHP_VERSION_ID<70100&&is_float($X)&&is_finite($X)){for($bk=15;$bk<17;$bk++){$I=sprintf("%.$bk"."G",$X);if((float)$I===$X)return$I;}return
sprintf("%.17G",$X);}return(is_resource($X)?stream_get_contents($X):$X);}function
fetch_field(){return(object)$this->getColumnMeta($this->_offset++);}}}function
add_driver($t,$B){SqlDriver::$drivers[$t]=$B;}function
get_driver($t){return
SqlDriver::$drivers[$t];}abstract
class
SqlDriver{static$instance;static$drivers=[];static$extensions=[];static$jush;static$passwords=true;static$serverSchemes=[];static$serverPorts=[];static$serverSocket=false;static$serverPath=false;static$serverFile=false;protected$conn;protected$types=[];var$delimiter=";";var$insertFunctions=[];var$editFunctions=[];var$unsigned=[];var$fulltextOperator="AGAINST";var$functions=[];var$grouping=[];var$onActions="RESTRICT|NO ACTION|CASCADE|SET NULL|SET DEFAULT";var$partitionBy=[];var$inout="IN|OUT|INOUT";var$enumLength="'(?:''|[^'\\\\]|\\\\.)*'";var$generated=[];var$primary="";var$query="";static
function
jushModule(){return"";}static
function
jushAutocomplete(array$U,$zm){$bn=[];foreach($U
as$S=>$Q){if(!$Q["dependent"])$bn[$S]=[];}foreach(driver()->allFields()as$S=>$o){foreach($o
as$n)$bn[$S][]=$n["field"];}return"jush.autocompleteSql('".idf_escape("")."', ".json_encode($bn).", ".json_encode($zm).")";}static
function
connect($N,$W,#[\SensitiveParameter]
$E){if(static::$serverFile)$Fj=server_parts(["path"=>$N]);else{$Fj=parse_server($N);if(!$Fj||($Fj["scheme"]&&!in_array($Fj["scheme"],static::$serverSchemes))||($Fj["socket"]&&!static::$serverSocket)||($Fj["path"]&&!static::$serverPath)||(substr($Fj["host"],0,1)=="/"&&!static::$serverSocket))return'Invalid server.';if($Fj["port"]!=""&&($Fj["port"]>65535||($Fj["port"]<1024&&!in_array($Fj["port"],static::$serverPorts))))return'Connecting to privileged ports is not allowed.';}$g=new
Db;return($g->attach($Fj,$W,$E)?:$g);}static
function
disconnect(){}function
__construct(Db$g){$this->conn=$g;}function
types(){return
call_user_func_array('array_merge',array_values($this->types));}function
structuredTypes(){return
array_map('array_keys',$this->types);}function
enumLength(array$n){}function
unconvertFunction(array$n){}function
select($S,array$M,array$Z,array$Oe,array$C=[],$z=1,$D=0,$jk=false){$fg=(count($Oe)<count($M));$G=adminer()->selectQueryBuild($M,$Z,$Oe,$C,$z,$D);if(!$G)$G="SELECT".limit(($_GET["page"]!="last"&&$z&&$Oe&&$fg&&JUSH=="sql"?"SQL_CALC_FOUND_ROWS ":"").implode(", ",$M)."\nFROM ".table($S),($Z?"\nWHERE ".implode(" AND ",$Z):"").($Oe&&$fg?"\nGROUP BY ".implode(", ",$Oe):"").($C?"\nORDER BY ".implode(", ",$C):""),$z,($D?$z*$D:0),"\n");$this->query=$G;$P=microtime(true);$I=$this->conn->query($G,(!$z&&!$jk?1:0));if($jk)echo
adminer()->selectQuery($G,$P,!$I);return$I;}function
delete($S,$vk,$z=0){$G="FROM ".table($S);return
queries("DELETE".($z?limit1($S,$G,$vk):" $G$vk"));}function
update($S,array$O,$vk,$z=0,$Gl="\n"){$Ao=[];foreach($O
as$x=>$X)$Ao[]="$x = $X";$G=table($S)." SET$Gl".implode(",$Gl",$Ao);return
queries("UPDATE".($z?limit1($S,$G,$vk,$Gl):" $G$vk"));}function
insert($S,array$O){return
queries("INSERT INTO ".table($S).($O?" (".implode(", ",array_keys($O)).")\nVALUES (".implode(", ",$O).")":" DEFAULT VALUES").$this->insertReturning($S));}function
insertReturning($S){return"";}function
insertUpdate($S,array$K,array$hk){foreach($K
as$O){$Z=[];foreach($O
as$x=>$X){if(isset($hk[idf_unescape($x)]))$Z[]="$x = $X";}if(!($Z&&$this->update($S,$O," WHERE ".implode(" AND ",$Z))&&$this->conn->affected_rows)&&!$this->insert($S,$O))return
false;}return
true;}function
begin(){remember_query("BEGIN");return$this->conn->begin();}function
commit(){remember_query("COMMIT");return$this->conn->commit();}function
rollback(){remember_query("ROLLBACK");return$this->conn->rollback();}function
slowQuery($G,$qn){}function
operators($Nm){return[];}function
convertSearch($u,array$X,array$n){return$u;}function
value($X,array$n){return(method_exists($this->conn,'value')?$this->conn->value($X,$n):$X);}function
quoteBinary($nl){return
q($nl);}function
md5($d,array$n){}function
typeName(\stdClass$n){return(isset($n->native_type)?$n->native_type:"");}function
warnings(){}function
errorLine($G){return
0;}function
tableHelp($B,$jg=false){}function
inheritsFrom($S){return[];}function
inheritedTables($S){return[];}function
partitionsInfo($S){return[];}function
hasCStyleEscapes(){return
false;}function
hasEstimatedRows(){return
false;}function
isSystem($k,$L=""){return
information_schema($k,$L);}function
lineComment(){return"--";}function
blockComment(){return'/\*';}function
quoteStart(){return"['\"]|".$this->blockComment()."|".$this->lineComment();}function
quoteEnd($P){return($P=='/*'?'\*/':(preg_match("(^".$this->lineComment().")",$P)?"\n":preg_quote($P).($this->hasCStyleEscapes()?'|(\\\\.)':'')));}function
engines(){return[];}function
supportsIndex(array$T){return!is_view($T);}function
supportsAlterIndex(array$T){return
true;}function
supportsAlterTable(array$Nm){return
true;}function
indexAlgorithms(array$Nm){return[];}function
indexOpclasses(){return[];}function
shadowTables($S){return[];}function
routineTriggers($B){return[];}function
fulltextSql($B,array$v,$G,$ab){return"MATCH (".implode(", ",array_map('Adminer\idf_escape',$v["columns"])).") AGAINST (".q($G).($ab?" IN BOOLEAN MODE":"").")";}function
checkConstraints($S){return
get_key_vals("SELECT c.CONSTRAINT_NAME, CHECK_CLAUSE
FROM INFORMATION_SCHEMA.CHECK_CONSTRAINTS c
JOIN INFORMATION_SCHEMA.TABLE_CONSTRAINTS t
	ON c.CONSTRAINT_SCHEMA = t.CONSTRAINT_SCHEMA AND c.CONSTRAINT_NAME = t.CONSTRAINT_NAME".($this->conn->flavor=='maria'?" AND c.TABLE_NAME = ".q($S):"")."
WHERE c.CONSTRAINT_SCHEMA = ".q($_GET["ns"]!=""?$_GET["ns"]:DB)."
AND t.TABLE_NAME = ".q($S).(JUSH=="pgsql"?"
AND CHECK_CLAUSE NOT LIKE '% IS NOT NULL'":""),$this->conn);}function
allFields(){$I=[];if(JUSH!='sql'&&JUSH!='mssql'){foreach(tables_list()as$S=>$V)$I[$S]=array_values(fields($S));}elseif(DB!=""){foreach(get_rows("SELECT c.TABLE_NAME AS tab, c.COLUMN_NAME AS field, c.IS_NULLABLE AS nullable,
	c.DATA_TYPE AS type, c.CHARACTER_MAXIMUM_LENGTH AS length,
	".(JUSH=='sql'?"c.COLUMN_KEY = 'PRI'":"k.COLUMN_NAME")." AS ".idf_escape("primary")."
FROM INFORMATION_SCHEMA.COLUMNS c".(JUSH=='sql'?"":"
LEFT JOIN INFORMATION_SCHEMA.TABLE_CONSTRAINTS t ON c.TABLE_SCHEMA = t.TABLE_SCHEMA AND c.TABLE_NAME = t.TABLE_NAME AND t.CONSTRAINT_TYPE = 'PRIMARY KEY'
LEFT JOIN INFORMATION_SCHEMA.KEY_COLUMN_USAGE k
	ON t.CONSTRAINT_SCHEMA = k.CONSTRAINT_SCHEMA AND t.CONSTRAINT_NAME = k.CONSTRAINT_NAME AND c.TABLE_SCHEMA = k.TABLE_SCHEMA AND c.TABLE_NAME = k.TABLE_NAME AND c.COLUMN_NAME = k.COLUMN_NAME")."
WHERE c.TABLE_SCHEMA = ".q($_GET["ns"]!=""?$_GET["ns"]:DB)."
ORDER BY c.TABLE_NAME, c.ORDINAL_POSITION",$this->conn)as$J){$J["null"]=($J["nullable"]=="YES");$I[$J["tab"]][]=$J;}}return$I;}}add_driver("pgsql","PostgreSQL");if(isset($_GET["pgsql"])){define('Adminer\DRIVER',"pgsql");if(extension_loaded("pgsql")&&$_GET["ext"]!="pdo"){class
PgsqlDb
extends
SqlDb{var$extension="PgSQL";var$timeout=0;private$link,$string;function
attach(array$N,$W,#[\SensitiveParameter]
$E){$k=adminer()->database();$Uj=$N["port"];$rf=($N["host"]?:$N["socket"]);$this->string="host='$rf'".($Uj?" port=$Uj":"")." user='".addcslashes($W,"'\\")."' password='".addcslashes($E,"'\\")."'";$wm=adminer()->connectSsl();if(isset($wm["mode"]))$this->string
.=" sslmode=$wm[mode]";if(strpos($this->string.$k,"\0")!==false)return'Invalid credentials.';$Ed=php_errors(function()use($k){$this->link=pg_connect("$this->string dbname='".($k!=""?addcslashes($k,"'\\"):"postgres")."'",PGSQL_CONNECT_FORCE_NEW);if(!$this->link&&$k!="")$this->link=pg_connect("$this->string dbname='postgres'",PGSQL_CONNECT_FORCE_NEW);});if($this->link){adminer()->executeQuery("SET client_encoding TO 'UTF8'",function(){return!pg_set_client_encoding($this->link,"UTF8");});}return($this->link?'':(string)end($Ed));}function
quote($R){return
pg_escape_literal($this->link,$R);}function
value($X,array$n){return($n["type"]=="bytea"&&$X!==null?pg_unescape_bytea($X):$X);}function
select_db($wc){if($wc==pg_dbname($this->link))return
true;$Ed=php_errors(function()use($wc,&$I){$I=pg_connect("$this->string dbname='".addcslashes($wc,"'\\")."'",PGSQL_CONNECT_FORCE_NEW);});if($I)$this->link=$I;elseif($Ed)$this->error=end($Ed);return$I;}function
close(){$this->link=@pg_connect("$this->string dbname='postgres'");}function
query($G,$Un=false){if(self::$untrusted)$H=($this->execute("BEGIN READ ONLY")?$this->execute($G,[]):false);else$H=$this->execute($G);$this->error="";if(!$H){$this->error=pg_last_error($this->link);$I=false;}elseif(!pg_num_fields($H)&&pg_result_status($H)!=PGSQL_TUPLES_OK){$this->affected_rows=pg_affected_rows($H);$I=true;}else$I=new
Result($H);if(self::$untrusted)$this->execute("COMMIT");if($this->timeout){$this->timeout=0;$this->query("RESET statement_timeout");}return$I;}private
function
execute($G,$uj=null){return
adminer()->executeQuery($G,function()use($G,$uj){return($uj===null?@pg_query($this->link,$G):@pg_query_params($this->link,$G,$uj));});}function
warnings(){if(PHP_VERSION_ID>=70100){$I=implode("\n",pg_last_notice($this->link,PGSQL_NOTICE_ALL));pg_last_notice($this->link,PGSQL_NOTICE_CLEAR);}else$I=pg_last_notice($this->link);return
nl_br(h($I));}function
inTransaction(){$Q=pg_transaction_status($this->link);return$Q==PGSQL_TRANSACTION_INTRANS||$Q==PGSQL_TRANSACTION_INERROR;}function
copyFrom($S,array$K){$Ed=[];$I=adminer()->executeQuery("COPY $S FROM stdin",function()use($S,$K,&$Ed){$Ed=php_errors(function()use($S,$K,&$I){$I=pg_copy_from($this->link,$S,$K);});return$I;});$this->error=(string)end($Ed);return$I;}}class
Result{var$num_rows;private$result,$offset=0;function
__construct($H){$this->result=$H;$this->num_rows=pg_num_rows($H);}function
fetch_assoc(){return
pg_fetch_assoc($this->result);}function
fetch_row(){return
pg_fetch_row($this->result);}function
fetch_field(){$d=$this->offset++;$I=new
\stdClass;$I->orgtable=pg_field_table($this->result,$d);$I->name=pg_field_name($this->result,$d);$I->native_type=pg_field_type($this->result,$d);return$I;}}}elseif(extension_loaded("pdo_pgsql")){class
PgsqlDb
extends
PdoDb{var$extension="PDO_PgSQL";var$timeout=0;private$string,$username,$password,$database;function
attach(array$N,$W,#[\SensitiveParameter]
$E){$k=adminer()->database();$Uj=$N["port"];$rf=($N["host"]?:$N["socket"]);$this->string="pgsql:host='$rf'".($Uj?" port=$Uj":"")." client_encoding=utf8";$wm=adminer()->connectSsl();if(isset($wm["mode"]))$this->string
.=" sslmode=$wm[mode]";$this->username=$W;$this->password=$E;$this->database=($k!=""?$k:"postgres");return$this->dsn("$this->string dbname='".addcslashes($this->database,"'\\")."'",$W,$E);}function
select_db($wc){if($wc!=$this->database){$m=$this->dsn("$this->string dbname='".addcslashes($wc,"'\\")."'",$this->username,$this->password);if($m!=""){$this->error=$m;return
false;}$this->database=$wc;}return
true;}function
query($G,$Un=false){$I=(self::$untrusted?$this->readOnlyQuery($G):parent::query($G,$Un));if($this->timeout){$this->timeout=0;parent::query("RESET statement_timeout");}return$I;}private
function
readOnlyQuery($G){$this->error="";if(!$this->execute("BEGIN READ ONLY"))return
false;$I=$this->execute($G,[]);if($I)$this->store_result($I);$this->execute("COMMIT");return$I;}private
function
execute($G,$uj=null){return
adminer()->executeQuery($G,function()use($G,$uj){$H=($uj===null?$this->pdo->query($G):$this->pdo->prepare($G));if($H&&($uj===null||$H->execute($uj)))return$H;list(,$this->errno,$this->error)=($H?$H->errorInfo():$this->pdo->errorInfo());if(!$this->error)$this->error='Unknown error.';return
false;});}function
warnings(){}function
copyFrom($S,array$K){$I=adminer()->executeQuery("COPY $S FROM stdin",function()use($S,$K){return$this->pdo->pgsqlCopyFromArray($S,$K);});$this->error=idx($this->pdo->errorInfo(),2)?:'';return$I;}function
close(){}}}if(class_exists('Adminer\PgsqlDb')){class
Db
extends
PgsqlDb{function
multi_query($G){if(preg_match('~\bCOPY\s+(.+?)\s+FROM\s+stdin;\n?(.*)\n\\\\\.$~is',str_replace("\r\n","\n",$G),$A)){$K=explode("\n",$A[2]);$this->multi=false;$this->affected_rows=count($K);return$this->copyFrom($A[1],$K);}return
parent::multi_query($G);}}}class
Driver
extends
SqlDriver{static$extensions=["PgSQL","PDO_PgSQL"];static$jush="pgsql";static$serverSocket=true;var$functions=["char_length","lower","round","to_hex","to_timestamp","upper"];var$grouping=["avg","count","count distinct","max","min","sum"];var$nsOid="(SELECT oid FROM pg_namespace WHERE nspname = current_schema())";private$userTypes=[];function
operators($Nm){return["=","<",">","<=",">=","!=","~","~*","!~","LIKE","LIKE %%","ILIKE","ILIKE %%","IN","BETWEEN","IS NULL","NOT LIKE","NOT ILIKE","NOT IN","IS NOT NULL","SQL"];}static
function
connect($N,$W,#[\SensitiveParameter]
$E){$g=parent::connect($N,$W,$E);if(is_string($g))return$g;$Do=get_val("SELECT version()",0,$g);$g->flavor=(preg_match('~CockroachDB~',$Do)?'cockroach':'');$g->server_info=preg_replace('~^\D*([\d.]+[-\w]*).*~','\1',$Do);if(min_version(9,0,$g))$g->query("SET application_name = 'Adminer'");if($g->flavor=='cockroach')add_driver(DRIVER,"CockroachDB");return$g;}function
__construct(Db$g){parent::__construct($g);$this->types=['Numbers'=>["smallint"=>5,"integer"=>10,"bigint"=>19,"boolean"=>1,"numeric"=>0,"real"=>7,"double precision"=>16,"money"=>20],'Date and time'=>["date"=>10,"time"=>8,"timestamp"=>19,"timestamptz"=>25,"interval"=>0],'Strings'=>["character"=>0,"character varying"=>0,"text"=>0,"tsquery"=>0,"tsvector"=>0,"uuid"=>0,"xml"=>0],'Binary'=>["bit"=>0,"bit varying"=>0,"bytea"=>0],'Network'=>["cidr"=>43,"inet"=>43,"macaddr"=>17,"macaddr8"=>23,"txid_snapshot"=>0],'Geometry'=>["box"=>0,"circle"=>0,"line"=>0,"lseg"=>0,"path"=>0,"point"=>0,"polygon"=>0],];if(min_version(9.2,0,$g)){$this->types['Strings']["json"]=4294967295;$this->types['Ranges']=["int4range"=>0,"int8range"=>0,"numrange"=>0,"daterange"=>0,"tsrange"=>0,"tstzrange"=>0];if(min_version(9.4,0,$g))$this->types['Strings']["jsonb"]=4294967295;}$this->insertFunctions=["char"=>"md5","date|time"=>"now",];$this->editFunctions=[number_type()=>"+/-","date|time"=>"+ interval/- interval","char|text"=>"||",];if(min_version(12,0,$g)){$this->generated[]="STORED";if(min_version(18,0,$g))$this->generated[]="VIRTUAL";}$this->partitionBy=["RANGE","LIST"];if(!$g->flavor)$this->partitionBy[]="HASH";}function
enumLength(array$n){$Ai=$this->userTypes[$n["type"]];return($Ai&&!preg_match('~]$~',$n["length"])?type_values($Ai):"");}function
setUserTypes(array$Tn){$this->userTypes=array_flip($Tn);$this->types['User types']=array_fill_keys(array_keys($this->userTypes),0);}function
insertReturning($S){$La=array_filter(fields($S),function($n){return$n['auto_increment'];});return(count($La)==1?" RETURNING ".idf_escape(key($La)):"");}function
insertUpdate($S,array$K,array$hk){$e=array_keys(reset($K));$Sb=[];$fo=[];foreach($e
as$x){if(isset($hk[idf_unescape($x)]))$Sb[]=$x;else$fo[]="$x = EXCLUDED.$x";}if(!$Sb||!min_version(9.5)||count($Sb)!=count($hk))return
parent::insertUpdate($S,$K,$hk);$ck="INSERT INTO ".table($S)." (".implode(", ",$e).") VALUES\n";$Fm="\nON CONFLICT (".implode(", ",$Sb).")".($fo?" DO UPDATE SET ".implode(", ",$fo):" DO NOTHING");$Ao=[];$y=0;foreach($K
as$O){$Y="(".implode(", ",$O).")";if($Ao&&strlen($ck)+$y+strlen($Y)+strlen($Fm)>1e6){if(!queries($ck.implode(",\n",$Ao).$Fm))return
false;$Ao=[];$y=0;}$Ao[]=$Y;$y+=strlen($Y)+2;}return
queries($ck.implode(",\n",$Ao).$Fm);}function
slowQuery($G,$qn){$this->conn->query("SET statement_timeout = ".(1000*$qn));$this->conn->timeout=1000*$qn;return$G;}function
convertSearch($u,array$X,array$n){$Lj=preg_match('(LIKE|^!?~)',$X["op"]);$Xh=preg_match('~^(character( varying)?|text|citext|bpchar|name)$~',$n["type"])||(!$Lj&&preg_match('~'.number_type().'|^(date|time|timetz|timestamp|timestamptz|boolean|uuid|inet|cidr|macaddr8?)$~',$n["type"]));return($Xh&&!preg_match('~\[]$~',$n["full_type"])?$u:"CAST($u AS text)");}function
quoteBinary($nl){return"decode('".bin2hex($nl)."', 'hex')";}function
md5($d,array$n){if(is_blob($n)||preg_match('~'.text_type().'~',$n["type"]))return"MD5($d)";}function
warnings(){return$this->conn->warnings();}function
errorLine($G){return(preg_match('~^LINE (\d+):~m',$this->conn->error,$A)?(int)$A[1]:0);}function
tableHelp($B,$jg=false){$Rg=["information_schema"=>"infoschema","pg_catalog"=>($jg?"view":"catalog"),];$_=$Rg[$_GET["ns"]];if($_)return"$_-".str_replace("_","-",$B).".html";}function
inheritsFrom($S){return
get_rows("SELECT relname AS table, nspname AS ns FROM pg_class JOIN pg_inherits ON inhparent = oid JOIN pg_namespace ON relnamespace = pg_namespace.oid WHERE inhrelid = ".$this->tableOid($S)." ORDER BY 2, 1");}function
inheritedTables($S){return
get_rows("SELECT relname AS table, nspname AS ns FROM pg_inherits JOIN pg_class ON inhrelid = oid JOIN pg_namespace ON relnamespace = pg_namespace.oid WHERE inhparent = ".$this->tableOid($S)." ORDER BY 2, 1");}function
partitionsInfo($S){$J=(min_version(10)?$this->conn->query("SELECT * FROM pg_partitioned_table WHERE partrelid = ".$this->tableOid($S))->fetch_assoc():null);if($J){$c=get_vals("SELECT attname FROM pg_attribute WHERE attrelid = $J[partrelid] AND attnum IN (".str_replace(" ",", ",$J["partattrs"]).")");$db=['h'=>'HASH','l'=>'LIST','r'=>'RANGE'];return["partition_by"=>$db[$J["partstrat"]],"partition"=>implode(", ",array_map('Adminer\idf_escape',$c)),];}return[];}function
routineTriggers($B){return
get_rows("SELECT nspname AS ns, relname AS table, tgname AS trigger
FROM pg_trigger
JOIN pg_class ON tgrelid = pg_class.oid
JOIN pg_namespace ON relnamespace = pg_namespace.oid
WHERE NOT tgisinternal AND tgfoid = substring(".q($B).", '[0-9]+\$')::oid
ORDER BY 1, 2, 3");}function
tableOid($S){return"(SELECT oid FROM pg_class WHERE relnamespace = $this->nsOid AND relname = ".q($S)." AND relkind IN ('r', 'm', 'v', 'f', 'p'))";}function
allFields(){$I=[];$K=get_rows("SELECT c.relname AS tab, a.attname AS field, a.attnotnull::int,
	format_type(a.atttypid, a.atttypmod) AS full_type, i.indrelid AS primary
FROM pg_class c
JOIN pg_attribute a ON a.attrelid = c.oid AND a.attnum > 0 AND NOT a.attisdropped
LEFT JOIN pg_index i ON i.indrelid = c.oid AND i.indisprimary AND a.attnum = ANY(i.indkey)
WHERE c.relnamespace = $this->nsOid
AND c.relkind IN ('r', 'm', 'v', 'f', 'p')".(min_version(10)?"
AND c.relispartition IS NOT TRUE":"")."
ORDER BY c.relname, a.attnum",$this->conn);foreach($K
as$J){parse_full_type($J);$J["null"]=!$J["attnotnull"];$I[$J["tab"]][]=$J;}return$I;}function
indexAlgorithms(array$Nm){static$I=[];if(!$I)$I=get_vals("SELECT amname FROM pg_am".(min_version(9.6)?" WHERE amtype = 'i'":"")." ORDER BY amname = '".($this->conn->flavor=='cockroach'?"prefix":"btree")."' DESC, amname");return$I;}function
indexOpclasses(){static$I=[];if(!$I&&$this->conn->flavor!='cockroach')$I=get_vals("SELECT DISTINCT opcname FROM pg_catalog.pg_opclass WHERE NOT opcdefault ORDER BY opcname");return$I;}function
supportsIndex(array$T){return$T["Engine"]!="view";}function
hasCStyleEscapes(){static$fb;if($fb===null)$fb=(get_val("SHOW standard_conforming_strings",0,$this->conn)=="off");return$fb;}function
quoteStart(){return"(?<![\\w\$\x80-\xFF])[eE]'|\\\$(?:[a-zA-Z]\\w*)?\\\$|".parent::quoteStart();}function
quoteEnd($P){return(preg_match("~^e'~i",$P)?"'|(\\\\.)":parent::quoteEnd($P));}function
hasEstimatedRows(){return
true;}function
isSystem($k,$L=""){return($L!=""?information_schema($k,$L)||preg_match('~^pg_~',$L):in_array($k,["postgres","template1"])||($this->conn->flavor=='cockroach'&&$k=="system"));}}function
idf_escape($u){return'"'.str_replace('"','""',$u).'"';}function
table($u){return($_POST["schema_style"]===""&&$_GET["ns"]!=""?idf_escape($_GET["ns"]).".":"").idf_escape($u);}function
get_databases($se){return
get_vals("SELECT datname FROM pg_database
WHERE datallowconn = TRUE AND has_database_privilege(datname, 'CONNECT')
ORDER BY datname");}function
limit($G,$Z,$z,$_i=0,$Gl=" "){return" $G$Z".($z?$Gl."LIMIT $z".($_i?" OFFSET $_i":""):"");}function
limit1($S,$G,$Z,$Gl="\n"){return(preg_match('~^INTO~',$G)?limit($G,$Z,1,0,$Gl):" $G".(is_view(table_status1($S))?$Z:$Gl."WHERE (tableoid, ctid) = (SELECT tableoid, ctid FROM ".table($S).$Z.$Gl."LIMIT 1)"));}function
db_collation($k,array$Hb){static$I;if($I===null)$I=get_key_vals("SELECT datname, datcollate FROM pg_database");return$I[$k];}function
logged_user(){return
get_val("SELECT user");}function
tables_list(){$G="SELECT table_name, table_type FROM information_schema.tables WHERE table_schema = current_schema()";if(support("materializedview"))$G
.="
UNION ALL
SELECT matviewname, 'MATERIALIZED VIEW'
FROM pg_matviews
WHERE schemaname = current_schema()";$G
.="
ORDER BY 1";return
get_key_vals($G);}function
count_tables(array$j){$I=[];foreach($j
as$k){if(connection()->select_db($k))$I[$k]=count(tables_list());}return$I;}function
table_status($B="",$Yd=false){static$df;if($df===null)$df=get_val("SELECT 'pg_table_size'::regproc");$Kl=(!$Yd&&min_version(10));$I=[];foreach(get_rows("SELECT
	relname AS \"Name\",
	CASE relkind WHEN 'v' THEN 'view' WHEN 'm' THEN 'materialized view' ELSE 'table' END AS \"Engine\"".($df?",
	pg_table_size(c.oid) AS \"Data_length\",
	pg_indexes_size(c.oid) AS \"Index_length\"":"").",
	obj_description(c.oid, 'pg_class') AS \"Comment\",
	".(min_version(12)?"''":"CASE WHEN relhasoids THEN 'oid' ELSE '' END")." AS \"Oid\",
	reltuples AS \"Rows\",
	EXISTS (SELECT 1 FROM pg_index WHERE indrelid = c.oid AND NOT indisvalid)::int AS invalid_index,
	".($Kl?"seq.last_value":"NULL")." AS \"Auto_increment\"".(min_version(10)?",
	relispartition::int AS dependent,
	CASE WHEN relispartition THEN (SELECT p.relname FROM pg_inherits JOIN pg_class p ON p.oid = inhparent WHERE inhrelid = c.oid) END AS partition_of":"")."
FROM pg_class c
".($Kl?"LEFT JOIN (
	SELECT d.refobjid, max(s.last_value) AS last_value
	FROM pg_depend d
	JOIN pg_class sc ON sc.oid = d.objid AND sc.relkind = 'S' AND sc.relnamespace = ".driver()->nsOid."
	JOIN pg_sequences s ON s.schemaname = current_schema() AND s.sequencename = sc.relname
	WHERE d.classid = 'pg_class'::regclass AND d.refclassid = 'pg_class'::regclass AND d.deptype IN ('a', 'i')
	".($B!=""?"AND d.refobjid = ".driver()->tableOid($B):"")."
	GROUP BY d.refobjid
) seq ON seq.refobjid = c.oid
":"")."WHERE relkind IN ('r', 'm', 'v', 'f', 'p')
AND relnamespace = ".driver()->nsOid."
".($B!=""?"AND relname = ".q($B):"ORDER BY relname"))as$J)$I[$J["Name"]]=$J;return$I;}function
is_view(array$T){return
in_array($T["Engine"],["view","materialized view"]);}function
fk_support(array$T){return
true;}function
parse_full_type(array&$J){static$va=['timestamp without time zone'=>'timestamp','timestamp with time zone'=>'timestamptz','time without time zone'=>'time','time with time zone'=>'timetz',];preg_match('~([^([]+)(\((.*)\))?([a-z ]+)?((\[[0-9]*])*)$~',$J["full_type"],$A);list(,$V,$y,$J["length"],$ma,$Ea)=$A;$J["length"].=$Ea;$tb=$V.$ma;if(isset($va[$tb])){$J["type"]=$va[$tb];$J["full_type"]=$J["type"].$y.$Ea;}else{$Vn=idf_unescape($V);$J["type"]=(is_user_type($Vn)?$Vn:$V);$J["full_type"]=$J["type"].$y.$ma.$Ea;}}function
fields($S){$I=[];foreach(get_rows("SELECT
	a.attname AS field,
	format_type(a.atttypid, a.atttypmod) AS full_type,
	pg_get_expr(d.adbin, d.adrelid) AS default,
	a.attnotnull::int,
	i.indrelid AS primary,
	t.typcategory,
	col_description(a.attrelid, a.attnum) AS comment".(min_version(10)?",
	a.attidentity".(min_version(12)?",
	a.attgenerated":""):"")."
FROM pg_attribute a
JOIN pg_type t ON t.oid = a.atttypid
LEFT JOIN pg_attrdef d ON a.attrelid = d.adrelid AND a.attnum = d.adnum
LEFT JOIN pg_index i ON a.attrelid = i.indrelid AND a.attnum = ANY(i.indkey) AND i.indisprimary
WHERE a.attrelid = ".driver()->tableOid($S)."
AND NOT a.attisdropped
AND a.attnum > 0
ORDER BY a.attnum")as$J){parse_full_type($J);$J["default_sql"]=($J["default"]!==null&&!$J["attidentity"]&&!$J["attgenerated"]&&!preg_match("~^(('(?:[^']|'')*'|NULL)(::[^,)]+)?|[-+]?[\\d.]+|true|false)$~s",$J["default"]));if(in_array($J['attidentity'],['a','d']))$J['default']='GENERATED '.($J['attidentity']=='d'?'BY DEFAULT':'ALWAYS').' AS IDENTITY';$J["generated"]=idx(["s"=>"STORED","v"=>"VIRTUAL"],$J["attgenerated"],"");$J["composite"]=($J["typcategory"]=="C");$J["null"]=!$J["attnotnull"];$J["auto_increment"]=$J['attidentity']||preg_match('~^nextval\(~i',$J["default"])||preg_match('~^unique_rowid\(~',$J["default"]);$J["privileges"]=["insert"=>1,"select"=>1,"update"=>1,"where"=>1,"order"=>1];if(!$J['generated']&&preg_match('~(.+)::[^,)]+(.*)~',$J["default"],$A)&&($A[2]!=""||preg_match("~^('.*'|NULL)\$~s",$A[1])))$J["default"]=($A[1]=="NULL"?null:idf_unescape($A[1]).$A[2]);$I[$J["field"]]=$J;}return$I;}function
indexes($S,$h=null){$h=connection($h);$I=[];$Um=driver()->tableOid($S);$e=get_key_vals("SELECT attnum, attname FROM pg_attribute WHERE attrelid = $Um AND attnum > 0",$h);foreach(get_rows("SELECT relname, indisunique::int, indisprimary::int, indisvalid::int, indkey, indoption, amname,
	pg_get_expr(indpred, indrelid, true) AS partial, pg_get_expr(indexprs, indrelid) AS indexpr".($h->flavor=='cockroach'?"":",
	(SELECT string_agg(CASE WHEN opcdefault THEN '' ELSE opcname END, ' ' ORDER BY s)
		FROM generate_subscripts(indclass, 1) AS s JOIN pg_catalog.pg_opclass ON pg_opclass.oid = indclass[s]) AS opclasses")."
FROM pg_index
JOIN pg_class ON indexrelid = oid
JOIN pg_am ON pg_am.oid = pg_class.relam
WHERE indrelid = $Um
ORDER BY indisprimary DESC, indisunique DESC",$h)as$J){$Pk=$J["relname"];$I[$Pk]["type"]=($J["indisprimary"]?"PRIMARY":($J["indisunique"]?"UNIQUE":"INDEX"));$I[$Pk]["columns"]=[];$I[$Pk]["descs"]=[];$I[$Pk]["algorithm"]=$J["amname"];$I[$Pk]["partial"]=$J["partial"];$I[$Pk]["invalid"]=!$J["indisvalid"];$Lf=preg_split('~(?<=\)), (?=\()~',$J["indexpr"]);foreach(explode(" ",$J["indkey"])as$Mf)$I[$Pk]["columns"][]=($Mf?$e[$Mf]:array_shift($Lf));foreach(explode(" ",$J["indoption"])as$Nf)$I[$Pk]["descs"][]=(intval($Nf)&1?'1':null);$I[$Pk]["opclasses"]=($J["opclasses"]!=""?explode(" ",$J["opclasses"]):[]);$I[$Pk]["lengths"]=[];}return$I;}function
foreign_keys($S){$I=[];foreach(get_rows("SELECT conname, condeferrable::int AS deferrable, condeferred::int AS deferred, pg_get_constraintdef(oid) AS definition
FROM pg_constraint
WHERE conrelid = ".driver()->tableOid($S)."
AND contype = 'f'::char
ORDER BY conkey, conname")as$J){$J['deferrable']=($J['deferrable']?'':'NOT ').'DEFERRABLE'.($J['deferred']?' INITIALLY DEFERRED':'');if(preg_match('~FOREIGN KEY\s*\((.+)\)\s*REFERENCES (.+)\((.+)\)(.*)$~iA',$J['definition'],$A)){$J['source']=array_map('Adminer\idf_unescape',array_map('trim',explode(',',$A[1])));if(preg_match('~^(("([^"]|"")+"|[^"]+)\.)?"?("([^"]|"")+"|[^"]+)$~',$A[2],$ah)){$J['ns']=idf_unescape($ah[2]);$J['table']=idf_unescape($ah[4]);}$J['target']=array_map('Adminer\idf_unescape',array_map('trim',explode(',',$A[3])));$J['on_delete']=(preg_match("~ON DELETE (".driver()->onActions.")~",$A[4],$ah)?$ah[1]:'NO ACTION');$J['on_update']=(preg_match("~ON UPDATE (".driver()->onActions.")~",$A[4],$ah)?$ah[1]:'NO ACTION');$I[$J['conname']]=$J;}}return$I;}function
view($B){return["select"=>trim(get_val("SELECT pg_get_viewdef(".driver()->tableOid($B).")"))];}function
collations(){return(isset($_GET["database"])&&DB==""&&connection()->flavor!='cockroach'&&min_version(13)?get_vals("SELECT DISTINCT collcollate FROM pg_collation WHERE collprovider = 'c' ORDER BY 1"):[]);}function
information_schema($k,$L=""){$Lm=["information_schema","pg_catalog","pg_toast"];if(connection()->flavor=='cockroach'){$Lm[]="crdb_internal";$Lm[]="pg_extension";}return
in_array($L!=""?$L:get_schema(),$Lm);}function
error(){$I=h(connection()->error);if(preg_match('~^(.*\n)?([^\n]*)\n( *)\^(\n.*)?$~s',$I,$A))$I=$A[1].preg_replace('~((?:[^&]|&[^;]*;){'.strlen($A[3]).'})(.*)~','\1<b>\2</b>',$A[2]).$A[4];return
nl_br($I);}function
create_database($k,$Gb){return
queries("CREATE DATABASE ".idf_escape($k).($Gb?" TEMPLATE template0 LOCALE ".q($Gb):""));}function
drop_databases(array$j){connection()->close();return
apply_queries("DROP DATABASE",$j,'Adminer\idf_escape');}function
rename_database($B,$Gb){connection()->close();return!!queries("ALTER DATABASE ".idf_escape(DB)." RENAME TO ".idf_escape($B));}function
auto_increment(){return"";}function
alter_table($S,$B,array$o,array$ue,$f,$xd,$Gb,$La,$Cj){$b=[];$uk=[];if($S!=""&&$S!=$B)$uk[]="ALTER TABLE ".table($S)." RENAME TO ".table($B);$Hl="";$fj=($S!=""?fields($S):[]);foreach($o
as$n){$d=idf_escape($n[0]);$X=$n[1];if(!$X)$b[]="DROP $d";else{$ej=$fj[$n[0]];$cj=($ej?process_field($ej,$ej):[]);$yo=$X[5];unset($X[5]);if($n[0]==""){if(isset($X[6]))$X[1]=($X[1]==" bigint"?" big":($X[1]==" smallint"?" small":" "))."serial";$b[]=($S!=""?"ADD ":"  ").implode($X);if(isset($X[6]))$b[]=($S!=""?"ADD":" ")." PRIMARY KEY ($X[0])";}else{if($d!=$X[0])$uk[]="ALTER TABLE ".table($B)." RENAME $d TO $X[0]";if($X[1]!=$cj[1])$b[]="ALTER $d TYPE$X[1]";if($X[3]!=$cj[3]||isset($X[6])!=isset($cj[6])){$Il=$S."_".idf_unescape($X[0])."_seq";$b[]="ALTER $d ".($X[3]?"SET".preg_replace('~GENERATED ALWAYS(.*) (STORED|VIRTUAL)~','EXPRESSION\1',$X[3]):(isset($X[6])?"SET DEFAULT nextval(".q($Il).")":"DROP DEFAULT"));if(isset($X[6]))$Hl="CREATE SEQUENCE IF NOT EXISTS ".idf_escape($Il)." OWNED BY ".idf_escape($S).".$X[0]";}if($X[2]!=$cj[2])$b[]="ALTER $d ".($X[2]==" NULL"?"DROP NOT":"SET").$X[2];}if($yo!=$cj[5])$uk[]="COMMENT ON COLUMN ".table($B).".$X[0] IS ".($yo!=""?substr($yo,9):"''");}}if($S==""){$b=array_merge($b,$ue);$Q="";if($Cj){$Cb=(connection()->flavor=='cockroach');$Q=" PARTITION BY $Cj[partition_by]($Cj[partition])";if($Cj["partition_by"]=='HASH'){$Dj=+$Cj["partitions"];for($s=0;$s<$Dj;$s++)$uk[]="CREATE TABLE ".idf_escape($B."_$s")." PARTITION OF ".idf_escape($B)." FOR VALUES WITH (MODULUS $Dj, REMAINDER $s)";}else{$ek="MINVALUE";foreach($Cj["partition_names"]as$s=>$X){$Y=$Cj["partition_values"][$s];$yj=" VALUES ".($Cj["partition_by"]=='LIST'?"IN ($Y)":"FROM ($ek) TO ($Y)");if($Cb)$Q
.=($s?",":" (")."\n  PARTITION ".(preg_match('~^DEFAULT$~i',$X)?$X:idf_escape($X))."$yj";else$uk[]="CREATE TABLE ".idf_escape($B."_$X")." PARTITION OF ".idf_escape($B)." FOR$yj";$ek=$Y;}$Q
.=($Cb?"\n)":"");}}array_unshift($uk,"CREATE TABLE ".table($B)." (\n".implode(",\n",$b)."\n)$Q");}else{if($b)array_unshift($uk,"ALTER TABLE ".table($S)."\n".implode(",\n",$b));if($ue)$uk[]="ALTER TABLE ".table($B)."\n".implode(",\n",$ue);}if($Hl)array_unshift($uk,$Hl);if($f!==null)$uk[]="COMMENT ON TABLE ".table($B)." IS ".q($f);foreach($uk
as$G){if(!queries($G))return
false;}if($La!=""){foreach(fields($B)as$ce=>$n){if($n["auto_increment"])return!!queries("SELECT setval(pg_get_serial_sequence(".q(table($B)).", ".q($ce)."), $La)");}}return
true;}function
alter_indexes($S,$b){$i=[];$ed=[];$uk=[];$Qb=(support("concurrent_indexes")&&$_POST["concurrently"]?" CONCURRENTLY":"");foreach($b
as$X){if($X[0]=="UNIQUE"&&$X[2]=="DROP"&&!get_val("SELECT 1 FROM pg_constraint JOIN pg_class ON conindid = pg_class.oid WHERE conrelid = ".driver()->tableOid($S)." AND relname = ".q($X[1])))$X[0]="INDEX";if($X[0]!="INDEX")$i[]=($X[2]=="DROP"?"\nDROP CONSTRAINT ".idf_escape($X[1]):"\nADD".($X[1]!=""?" CONSTRAINT ".idf_escape($X[1]):"")." $X[0] ".($X[0]=="PRIMARY"?"KEY ":"")."(".implode(", ",$X[2]).")");elseif($X[2]=="DROP")$ed[]=idf_escape($X[1]);else$uk[]="CREATE INDEX$Qb ".idf_escape($X[1]!=""?$X[1]:uniqid($S."_"))." ON ".table($S).($X[3]?" USING $X[3]":"")." (".implode(", ",$X[2]).")".($X[4]?" WHERE $X[4]":"");}if($i)array_unshift($uk,"ALTER TABLE ".table($S).implode(",",$i));if($ed){$uk=array_merge(($Qb?array_map(function($u){return"DROP INDEX CONCURRENTLY $u";},$ed):["DROP INDEX ".implode(", ",$ed)]),$uk);}foreach($uk
as$G){if(!queries($G))return
false;}return
true;}function
truncate_tables(array$U){return!!queries("TRUNCATE ".implode(", ",array_map('Adminer\table',$U)));}function
drop_kinds(array$U){$I=["MATERIALIZED VIEW"=>[],"VIEW"=>[],"TABLE"=>[]];foreach($U
as$B=>$T)$I[strtoupper($T["Engine"])][]=table($B);return
array_filter($I);}function
drop_views(array$Fo){return
drop_tables($Fo);}function
drop_tables(array$U){$_m=[];foreach($U
as$S)$_m[$S]=table_status1($S);foreach(drop_kinds($_m)as$ug=>$Wh){if(!queries("DROP $ug ".implode(", ",$Wh)))return
false;}return
true;}function
move_tables(array$U,array$Fo,$fn){foreach(array_merge($U,$Fo)as$S){$Q=table_status1($S);if(!queries("ALTER ".strtoupper($Q["Engine"])." ".table($S)." SET SCHEMA ".idf_escape($fn)))return
false;}return
true;}function
trigger($B,$S){if($B=="")return["Statement"=>"EXECUTE PROCEDURE ()"];$e=[];$Z="WHERE trigger_schema = current_schema() AND event_object_table = ".q($S)." AND trigger_name = ".q($B);foreach(get_rows("SELECT * FROM information_schema.triggered_update_columns $Z")as$J)$e[]=$J["event_object_column"];$I=[];foreach(get_rows('SELECT trigger_name AS "Trigger", action_timing AS "Timing", event_manipulation AS "Event", \'FOR EACH \' || action_orientation AS "Type", action_statement AS "Statement"
FROM information_schema.triggers'."
$Z
ORDER BY event_manipulation DESC")as$J){if($e&&$J["Event"]=="UPDATE")$J["Event"].=" OF";$J["Of"]=implode(", ",$e);if($I)$J["Event"].=" OR $I[Event]";$I=$J;}return$I;}function
triggers($S){$I=[];$Ie=[];foreach(get_rows('SELECT t.tgname, r.routine_schema AS ns, r.specific_name AS function, r.routine_name AS name
FROM pg_catalog.pg_trigger t
JOIN information_schema.routines r ON substring(r.specific_name, \'[0-9]+$\')::oid = t.tgfoid
WHERE NOT t.tgisinternal AND t.tgrelid = (
	SELECT c.oid FROM pg_catalog.pg_class c JOIN pg_catalog.pg_namespace n ON n.oid = c.relnamespace WHERE n.nspname = current_schema() AND c.relname = '.q($S).'
)')as$J)$Ie[array_shift($J)]=$J;foreach(get_rows("SELECT * FROM information_schema.triggers WHERE trigger_schema = current_schema() AND event_object_table = ".q($S))as$J){$In=trigger($J["trigger_name"],$S);$I[$In["Trigger"]]=[$In["Timing"],$In["Event"]];if($Ie[$In["Trigger"]])$I[$In["Trigger"]][]=$Ie[$In["Trigger"]];}return$I;}function
trigger_options(){return["Timing"=>["BEFORE","AFTER"],"Event"=>["INSERT","UPDATE","UPDATE OF","DELETE","INSERT OR UPDATE","INSERT OR UPDATE OF","DELETE OR INSERT","DELETE OR UPDATE","DELETE OR UPDATE OF","DELETE OR INSERT OR UPDATE","DELETE OR INSERT OR UPDATE OF",],"Type"=>["FOR EACH ROW","FOR EACH STATEMENT"],];}function
routine($B,$V){$Ui=routine_options($V);$Dl=array_intersect_key(["VOLATILITY"=>"CASE p.provolatile WHEN 'i' THEN 'IMMUTABLE' WHEN 's' THEN 'STABLE' ELSE 'VOLATILE' END","NULL_INPUT"=>"CASE WHEN p.proisstrict THEN 'RETURNS NULL ON NULL INPUT' ELSE 'CALLED ON NULL INPUT' END","SECURITY"=>"CASE WHEN p.prosecdef THEN 'SECURITY DEFINER' ELSE 'SECURITY INVOKER' END","PARALLEL"=>"CASE p.proparallel WHEN 's' THEN 'PARALLEL SAFE' WHEN 'r' THEN 'PARALLEL RESTRICTED' ELSE 'PARALLEL UNSAFE' END",],$Ui);foreach($Dl
as$x=>$M)$Dl[$x]="$M AS \"$x\"";$K=get_rows('SELECT r.routine_definition AS definition, LOWER(r.external_language) AS language, '.($Dl?implode(', ',$Dl).', ':'').'r.*
FROM information_schema.routines r
LEFT JOIN pg_catalog.pg_proc p ON p.oid::text = substring(r.specific_name, \'[0-9]+$\')
WHERE r.routine_schema = current_schema() AND r.specific_name = '.q($B));if(!$K)return[];$I=$K[0];$I["definition"]=trim("$I[definition]","\r\n");$I["options"]=array_intersect_key($I,$Ui);$I["returns"]=["type"=>preg_replace('~^_(.*)~','\1[]',"$I[type_udt_name]")];$I["fields"]=get_rows("SELECT COALESCE(parameter_name, ordinal_position::text) AS field,
	CASE data_type WHEN 'USER-DEFINED' THEN udt_name WHEN 'ARRAY' THEN substr(udt_name, 2) || '[]' ELSE data_type END AS type,
	character_maximum_length AS length, parameter_mode AS inout, parameter_default AS \"default\", TRUE AS \"null\"
FROM information_schema.parameters
WHERE specific_schema = current_schema() AND specific_name = ".q($B)."
ORDER BY ordinal_position");return$I;}function
routines(){return
get_rows('SELECT specific_name AS "SPECIFIC_NAME", routine_type AS "ROUTINE_TYPE", routine_name AS "ROUTINE_NAME", type_udt_name AS "DTD_IDENTIFIER"
FROM information_schema.routines
WHERE routine_schema = current_schema()'.(connection()->flavor=='cockroach'?'':"
AND substring(specific_name, '[0-9]+\$')::oid NOT IN (SELECT objid FROM pg_catalog.pg_depend WHERE classid = 'pg_proc'::regclass AND deptype = 'e')").'
ORDER BY SPECIFIC_NAME');}function
routine_languages(){$I=[];foreach(get_vals("SELECT LOWER(lanname) FROM pg_catalog.pg_language")as$Cg)$I[$Cg]=(preg_match('~sql$~',$Cg)?"pgsql":"txt");return$I;}function
routine_options($el){$Cb=(connection()->flavor=='cockroach');$zl=($Cb?[]:["SECURITY"=>["SECURITY INVOKER","SECURITY DEFINER"]]);if($el=="PROCEDURE")return$zl;return["VOLATILITY"=>["VOLATILE","STABLE","IMMUTABLE"],"NULL_INPUT"=>["CALLED ON NULL INPUT","RETURNS NULL ON NULL INPUT"],]+$zl+($Cb?[]:["PARALLEL"=>["PARALLEL UNSAFE","PARALLEL RESTRICTED","PARALLEL SAFE"],]);}function
routine_id($B,array$J){$I=[];foreach($J["fields"]as$n){$y=$n["length"];$I[]=$n["type"].($y?"($y)":"");}return
idf_escape($B)."(".implode(", ",$I).")";}function
last_id($H){$J=(is_object($H)?$H->fetch_row():[]);return($J?$J[0]:0);}function
explain(Db$g,$G){return$g->query("EXPLAIN $G");}function
found_rows(array$T,array$Z){if(preg_match("~ rows=([0-9]+)~",get_val("EXPLAIN SELECT * FROM ".idf_escape($T["Name"]).($Z?" WHERE ".implode(" AND ",$Z):"")),$Ok))return$Ok[1];}function
types($Ud=false){$Cb=connection()->flavor=='cockroach';$vg=($Cb?"'e'":"'b','c','d','e'".(min_version(9.2)?",'r'":""));return
get_key_vals("SELECT t.oid, t.typname
FROM pg_type t
WHERE t.typnamespace = ".driver()->nsOid."
AND t.typtype IN ($vg)".($Cb?"
AND t.typelem = 0":"
AND (t.typrelid = 0 OR (SELECT c.relkind FROM pg_class c WHERE c.oid = t.typrelid) = 'c')"."
AND NOT EXISTS (SELECT 1 FROM pg_type e WHERE e.typarray = t.oid)".($Ud?'':"
AND t.oid NOT IN (SELECT objid FROM pg_catalog.pg_depend WHERE classid = 'pg_type'::regclass AND deptype = 'e')"))."
ORDER BY t.typname");}function
type_values($t){$Ad=get_vals("SELECT enumlabel FROM pg_enum WHERE enumtypid = $t ORDER BY enumsortorder");return($Ad?"'".implode("', '",array_map('addslashes',$Ad))."'":"");}function
collation_name($Ai){return(min_version(9.1)?"(SELECT collname FROM pg_collation WHERE oid = $Ai AND collname != 'default')":"NULL");}function
type_definition($t){$V=first(get_rows("SELECT typtype, typisdefined::int AS defined, typrelid FROM pg_type WHERE oid = $t"));$I=["kind"=>($V?$V["typtype"]:""),"definition"=>""];if(!$V||!$V["defined"])return$I;switch($I["kind"]){case'e':$Ao=get_vals("SELECT enumlabel FROM pg_enum WHERE enumtypid = $t ORDER BY enumsortorder");$I["definition"]="AS ENUM (".implode(", ",array_map('Adminer\q',$Ao)).")";break;case'c':$e=[];foreach(get_rows("SELECT attname, format_type(atttypid, atttypmod) AS full_type, ".collation_name("attcollation")." AS collation
FROM pg_attribute
WHERE attrelid = $V[typrelid] AND attnum > 0 AND NOT attisdropped
ORDER BY attnum")as$J)$e[]=idf_escape($J["attname"])." $J[full_type]".($J["collation"]?" COLLATE ".idf_escape($J["collation"]):"");$I["definition"]="AS (\n\t".implode(",\n\t",$e)."\n)";break;case'd':$bd=first(get_rows("SELECT format_type(typbasetype, typtypmod) AS base, typnotnull::int AS notnull, typdefault, ".collation_name("typcollation")." AS collation
FROM pg_type WHERE oid = $t"));$I["definition"]="AS $bd[base]".($bd["collation"]?" COLLATE ".idf_escape($bd["collation"]):"").($bd["typdefault"]!=""?" DEFAULT $bd[typdefault]":"").($bd["notnull"]?" NOT NULL":"");foreach(get_rows("SELECT conname, pg_get_constraintdef(oid) AS definition FROM pg_constraint WHERE contypid = $t AND contype != 'n' ORDER BY conname")as$J)$I["definition"].=" CONSTRAINT ".idf_escape($J["conname"])." $J[definition]";break;case'r':$Dk=first(get_rows("SELECT format_type(rngsubtype, NULL) AS subtype,
(SELECT opcname FROM pg_opclass WHERE oid = rngsubopc) AS subtype_opclass,
".collation_name("rngcollation")." AS collation,
NULLIF(rngcanonical, 0)::regproc::text AS canonical,
NULLIF(rngsubdiff, 0)::regproc::text AS subtype_diff".(min_version(14)?",
(SELECT typname FROM pg_type WHERE oid = rngmultitypid) AS multirange_type_name":"")."
FROM pg_range WHERE rngtypid = $t"));$Ui=[];foreach(["subtype"=>0,"subtype_opclass"=>1,"collation"=>1,"canonical"=>0,"subtype_diff"=>0,"multirange_type_name"=>1]as$x=>$Gd){if($Dk[$x]!="")$Ui[]=strtoupper($x)." = ".($Gd?idf_escape($Dk[$x]):$Dk[$x]);}$I["definition"]="AS RANGE (".implode(", ",$Ui).")";}return$I;}function
schemas(){return
get_vals("SELECT nspname FROM pg_namespace ORDER BY nspname");}function
get_schema(){if($_GET["ns"]!="")return$_GET["ns"];return(string)get_val("SELECT current_schema()");}function
set_schema($L,$h=null){$_GET["ns"]=$L;$I=get_val("SELECT set_config('search_path', ".q(idf_escape($L)).", false) FROM pg_namespace WHERE nspname = ".q($L),0,$h);driver()->setUserTypes(types(true));return!!$I;}function
schema_comment($L){return(string)get_val("SELECT obj_description(oid, 'pg_namespace') FROM pg_namespace WHERE nspname = ".q($L));}function
set_schema_comment($L,$f){return!!queries("COMMENT ON SCHEMA ".idf_escape($L)." IS ".q($f));}function
drop_sql(array$U){$I="";foreach(drop_kinds($U)as$ug=>$Wh)$I
.="DROP $ug IF EXISTS ".implode(", ",$Wh).";\n";return($I?"$I\n":"");}function
foreign_keys_sql($S){$I="";$pe=foreign_keys($S);ksort($pe);$Bb=(min_version(11)?array_flip(get_vals("SELECT conname FROM pg_constraint WHERE conrelid = ".driver()->tableOid($S)." AND contype = 'f' AND conparentid != 0")):[]);$Li=(driver()->partitionsInfo($S)?"":"ONLY ");foreach(array_diff_key($pe,$Bb)as$oe=>$ne){$I
.="ALTER TABLE $Li".table($S)." ADD CONSTRAINT ".idf_escape($oe)." ".preg_replace_callback('~( REFERENCES )([^(.]+)\(~',function(array$A){return$A[1].table(idf_unescape($A[2]))."(";},$ne["definition"]).";\n";}return($I?"$I\n":$I);}function
indexes_sql($S,$hk=""){$I="";$G="SELECT indexdef, quote_ident(schemaname) || '.' || quote_ident(tablename) AS qualified, quote_ident(current_database()) AS db
FROM pg_catalog.pg_indexes
WHERE schemaname = current_schema() AND tablename = ".q($S).($hk!=""?" AND indexname != ".q($hk):"").(min_version(11)?"
AND NOT EXISTS (SELECT 1 FROM pg_inherits WHERE inhrelid = (quote_ident(schemaname) || '.' || quote_ident(indexname))::regclass)":"");foreach(get_rows($G,null,"-- ")as$J)$I
.="\n\n".str_replace([" $J[db].$J[qualified] USING "," $J[qualified] USING "]," ".table($S)." USING ",$J["indexdef"]).";";return$I;}function
create_sql($S,$La,$Dm){$Zk=[];$Kl=[];$Ll=[];$Jl=[];$Q=table_status1($S);if(is_view($Q)){$Eo=view($S);$i="CREATE ".strtoupper($Q["Engine"])." ".table($S)." AS ".rtrim($Eo["select"],";").";";return
rtrim($i.indexes_sql($S),';');}$o=fields($S);if(count($Q)<2||empty($o))return"";$Ob=($Q['Comment']?"\n\nCOMMENT ON TABLE ".table($Q['Name'])." IS ".q($Q['Comment']).";":"");foreach($o
as$ce=>$n){if($n['comment'])$Ob
.="\n\nCOMMENT ON COLUMN ".table($Q['Name']).".".idf_escape($ce)." IS ".q($n['comment']).";";}$yj=driver()->partitionsInfo($Q['Name']);$_j=($yj?"\nPARTITION BY $yj[partition_by]($yj[partition])":"");if($Q['partition_of']!=""){$Um=driver()->tableOid($S);$vb=get_vals("SELECT 'CONSTRAINT ' || quote_ident(conname) || ' ' || pg_get_constraintdef(oid)
FROM pg_constraint
WHERE conrelid = $Um AND contype = 'c' AND conislocal
ORDER BY conname");$I="CREATE TABLE ".table($Q['Name'])." PARTITION OF ".table($Q['partition_of']).($vb?" (\n    ".implode(",\n    ",$vb)."\n)":"")." ".get_val("SELECT pg_get_expr(relpartbound, oid) FROM pg_class WHERE oid = $Um")."$_j;$Ob".indexes_sql($S);return
rtrim($I,';');}$I="CREATE TABLE ".table($Q['Name'])." (\n    ";$Sm=q(table($Q['Name']));foreach($o
as$n){$Ml="";if($n['default']=="nextval('$Q[Name]_$n[field]_seq')"){$Ml=table("$Q[Name]_$n[field]_seq");$n['default']=null;$n['full_type']=preg_replace('~int(eger)?~','serial',$n['full_type']);}$wj=idf_escape($n['field']).' '.full_type_sql($n).preg_replace_callback('~(nextval\(\')([^.\']+)\'~',function(array$A){return$A[1].str_replace("'","''",table(idf_unescape($A[2])))."'";},default_value($n)).($n['null']?"":" NOT NULL");$Zk[]=$wj;if(preg_match('~nextval\(\'([^\']+)\'\)~',$n['default'],$bh)){$Il=$bh[1];$lm=first(get_rows((min_version(10)?"SELECT *, cache_size AS cache_value FROM pg_sequences WHERE schemaname = current_schema() AND sequencename = ".q(idf_unescape($Il)):"SELECT * FROM $Il"),null,"-- "));$Hl=table(idf_unescape($Il));$Kl[]=($Dm=="DROP+CREATE"?"DROP SEQUENCE IF EXISTS $Hl;\n":"")."CREATE SEQUENCE $Hl INCREMENT $lm[increment_by] MINVALUE $lm[min_value] MAXVALUE $lm[max_value]"." CACHE $lm[cache_value];";if(get_val("SELECT pg_get_serial_sequence($Sm, ".q($n['field']).")"))$Ll[]="\n\nALTER SEQUENCE $Hl OWNED BY ".table($Q['Name']).".".idf_escape($n['field']).";";if($La)$Jl[]=$Hl;}elseif($La&&$n['auto_increment']){$Hl=($Ml?"":get_val("SELECT pg_get_serial_sequence($Sm, ".q($n['field']).")::regclass"));$Jl[]=($Hl?table(idf_unescape($Hl)):$Ml);}}if(!empty($Kl))$I=implode("\n\n",$Kl)."\n\n$I";$hk="";foreach(indexes($S)as$Jf=>$v){if($v['type']=='PRIMARY'){$hk=$Jf;$Zk[]="CONSTRAINT ".idf_escape($Jf)." PRIMARY KEY (".implode(', ',array_map('Adminer\idf_escape',$v['columns'])).")";}}foreach(driver()->checkConstraints($S)as$Ub=>$Wb)$Zk[]="CONSTRAINT ".idf_escape($Ub)." CHECK ($Wb)";$I
.=implode(",\n    ",$Zk)."\n)";$I
.=$_j;$I
.=(min_version(12)?"":"\nWITH (oids = ".($Q['Oid']?'true':'false').")").";";$I
.=implode($Ll);$I
.=$Ob;$I
.=indexes_sql($S,$hk);foreach(array_filter($Jl)as$Hl){$lm=first(get_rows("SELECT last_value, is_called::int FROM $Hl",null,"-- "));if($lm['is_called'])$I
.="\n\nDO \$\$ BEGIN PERFORM setval(".q($Hl).", $lm[last_value]); END \$\$;";}return
rtrim($I,';');}function
truncate_sql($S){return"TRUNCATE ".table($S);}function
truncate_all_sql(array$U){return($U?"TRUNCATE ".implode(", ",array_map('Adminer\table',$U)).";\n\n":"");}function
trigger_sql($S){$Q=table_status1($S);$I="";$Bb=(min_version(13)?array_flip(get_vals("SELECT tgname FROM pg_trigger WHERE tgrelid = ".driver()->tableOid($S)." AND tgparentid != 0")):[]);foreach(array_diff_key(triggers($S),$Bb)as$Hn=>$Gn){$In=trigger($Hn,$Q['Name']);$I
.="\nCREATE TRIGGER ".idf_escape($In['Trigger'])." $In[Timing] $In[Event] ON ".table($Q['Name'])." $In[Type] $In[Statement];;\n";}return$I;}function
use_sql($wc,$Dm=""){$B=idf_escape($wc);$I="";if(preg_match('~CREATE~',$Dm)){if($Dm=="DROP+CREATE")$I="DROP DATABASE IF EXISTS $B;\n";$I
.="CREATE DATABASE $B;\n";}return"$I\\connect $B";}function
use_schema_sql($L,$Dm){$B=idf_escape($L);$I="";if(preg_match('~CREATE~',$Dm)){if($Dm=="DROP+CREATE")$I="DROP SCHEMA IF EXISTS $B CASCADE;\n";$I
.="CREATE SCHEMA IF NOT EXISTS $B;\n";$f=schema_comment($L);if($f!="")$I
.="COMMENT ON SCHEMA $B IS ".q($f).";\n";}return$I."SET search_path TO $B";}function
show_variables(){return
get_rows("SHOW ALL");}function
process_list(){return
get_rows("SELECT * FROM pg_stat_activity ORDER BY ".(min_version(9.2)?"pid":"procpid"));}function
convert_field(array$n){if(preg_match('~^(geometry|geography)$~',$n["type"])&&strpos($n["full_type"],"[")===false)return"ST_AsEWKT(".idf_escape($n["field"]).")";}function
unconvert_field(array$n,$I){return($n["composite"]?"$I::".full_type_sql($n):$I);}function
support($Zd){return
preg_match('~^(check|columns|comment|database|drop_col|dump|descidx|fast_status|indexes|kill|partial_indexes|routine'.'|routine_default|scheme|sequence|sql|table|trigger|type|variables|view'.(min_version(9.3)?'|materializedview':'').(min_version(11)?'|procedure':'').(connection()->flavor=='cockroach'?'':'|deferrable').(connection()->flavor=='cockroach'?'':'|transaction_ddl').(connection()->flavor=='cockroach'||!min_version(9.1)?'':'|extension').(connection()->flavor=='cockroach'||!min_version(9.2)?'':'|concurrent_indexes').(connection()->flavor=='cockroach'?'':'|processlist').')$~',$Zd);}function
kill_process($t){return
queries("SELECT pg_terminate_backend(".number($t).")");}function
max_connections(){return
get_val("SHOW max_connections");}}add_driver("sqlite","SQLite");if(isset($_GET["sqlite"])){define('Adminer\DRIVER',"sqlite");if(class_exists("SQLite3")&&$_GET["ext"]!="pdo"){abstract
class
SqliteDb
extends
SqlDb{var$extension="SQLite3";private$link;function
attach(array$N,$W,#[\SensitiveParameter]
$E){$this->link=new
\SQLite3($N["path"]);if(method_exists($this->link,'setAuthorizer'))$this->link->setAuthorizer([$this,'authorize']);$Do=\SQLite3::version();$this->server_info=$Do["versionString"];return'';}function
query($G,$Un=false){$H=adminer()->executeQuery($G,function()use($G){return@$this->link->query($G);});$this->error="";if(!$H){$this->errno=$this->link->lastErrorCode();$this->error=$this->link->lastErrorMsg();return
false;}elseif($H->numColumns())return
new
Result($H);$this->affected_rows=$this->link->changes();return
true;}function
quote($R){return(is_utf8($R)?"'".$this->link->escapeString($R)."'":"x'".bin2hex($R)."'");}}class
Result{var$num_rows;private$result,$offset=0;function
__construct($H){$this->result=$H;}function
fetch_assoc(){return$this->result->fetchArray(SQLITE3_ASSOC);}function
fetch_row(){return$this->result->fetchArray(SQLITE3_NUM);}function
fetch_field(){$Tn=[1=>"integer","real","text","blob","null"];$d=$this->offset++;return(object)["name"=>$this->result->columnName($d),"native_type"=>$Tn[$this->result->columnType($d)],];}}}elseif(extension_loaded("pdo_sqlite")){abstract
class
SqliteDb
extends
PdoDb{var$extension="PDO_SQLite";function
attach(array$N,$W,#[\SensitiveParameter]
$E){$I=$this->dsn(DRIVER.":".$N["path"],"","",[],(class_exists('Pdo\Sqlite')?'Pdo\Sqlite':'PDO'));if(!$I&&method_exists($this->pdo,'setAuthorizer'))$this->pdo->setAuthorizer([$this,'authorize']);return$I;}function
quote($R){return(is_utf8($R)?parent::quote($R):"x'".bin2hex($R)."'");}function
store_result($H=null){$sa=$this->affected_rows;$I=parent::store_result($H);if(!$H&&$I===true)$this->affected_rows=$sa;return$I;}}}if(class_exists('Adminer\SqliteDb')){class
Db
extends
SqliteDb{private$attaching=false;private$total_changes=0;function
attach(array$N,$W,#[\SensitiveParameter]
$E){parent::attach($N,$W,$E);$this->total_changes=0;$this->query("PRAGMA foreign_keys = 1");$this->query("PRAGMA busy_timeout = 500");return'';}function
query($G,$Un=false){$I=parent::query($G,$Un);if($this->affected_rows){$H=parent::query("SELECT total_changes()");$J=($H?$H->fetch_row():false);if($J){if($J[0]==$this->total_changes)$this->affected_rows=0;$this->total_changes=$J[0];}}return$I;}function
select_db($p){if(preg_match('~^file:~',$p)&&!check_sqlite_name($p))return
false;$G="ATTACH ".$this->quote(preg_match("~(^[/\\\\]|:)~",$p)?$p:dirname($_SERVER["SCRIPT_FILENAME"])."/$p")." AS a";$this->attaching=true;$Ia=is_readable(file_from_uri($p))&&$this->query($G);$this->attaching=false;if($Ia)return!self::attach(server_parts(["path"=>$p]),'','');return
false;}function
authorize($ia,$Ca){return($ia!=24||$Ca===''||$this->attaching?0:1);}}}class
Driver
extends
SqlDriver{static$extensions=["SQLite3","PDO_SQLite"];static$jush="sqlite";static$passwords=false;static$serverFile=true;protected$types=[["integer"=>0,"real"=>0,"numeric"=>0,"text"=>0,"blob"=>0]];var$insertFunctions=["date"=>"current_date","time"=>"current_timestamp",];var$editFunctions=["^(?!.*(char|clob|text|blob))."=>"+/-","char|clob|text"=>"||",];var$fulltextOperator="MATCH";var$functions=["hex","length","lower","round","unixepoch","upper"];var$grouping=["avg","count","count distinct","group_concat","max","min","sum"];function
operators($Nm){$I=["=","<",">","<=",">=","!=","&","LIKE","LIKE %%","IN","BETWEEN","IS NULL","NOT LIKE","NOT IN","IS NOT NULL"];if(preg_match('~^fts\d+$~i',(string)idx($Nm,"Engine")))$I[]="MATCH";$I[]="SQL";return$I;}static
function
connect($N,$W,#[\SensitiveParameter]
$E){return
parent::connect(":memory:","","");}function
__construct(Db$g){parent::__construct($g);if(min_version(3.31,0,$g))$this->generated=["STORED","VIRTUAL"];if(min_version(3.37,0,$g))$this->types[0]["any"]=0;}function
structuredTypes(){return
array_keys($this->types[0]);}function
quoteBinary($nl){return"x".q(bin2hex($nl));}function
typeName(\stdClass$n){$I=strtolower(idx((array)$n,'sqlite:decl_type',parent::typeName($n)));return
idx(["string"=>"text","double"=>"real"],$I,$I);}function
engines(){$I=["table"];if(min_version("3.8.2")){if(min_version(3.37)){$I[]="STRICT";$I[]="STRICT, WITHOUT ROWID";}$I[]="WITHOUT ROWID";}return$I;}private
function
isVirtual(array$T){$xd=$T["Engine"];return$xd!=""&&!in_array($xd,array_merge(["view"],$this->engines()));}function
quoteStart(){return"[`[]|".parent::quoteStart();}function
quoteEnd($P){return($P=='['?']':parent::quoteEnd($P));}function
supportsIndex(array$T){return!is_view($T)&&!$this->isVirtual($T);}function
supportsAlterIndex(array$T){return$this->supportsIndex($T);}function
supportsAlterTable(array$Nm){return!$this->isVirtual($Nm);}function
shadowTables($S){$I=[];if(min_version(3.37)){foreach(get_vals("SELECT name FROM pragma_table_list WHERE schema = 'main' AND type = 'shadow' ORDER BY name")as$B){if(preg_match('(^'.preg_quote($S).'_[^_]*$)',$B))$I[]=["table"=>$B,"ns"=>""];}}return$I;}function
fulltextSql($B,array$v,$G,$ab){return
idf_escape($B)." MATCH ".q($G);}function
insertUpdate($S,array$K,array$hk){$Ao=[];foreach($K
as$O)$Ao[]="(".implode(", ",$O).")";return
queries("REPLACE INTO ".table($S)." (".implode(", ",array_keys(reset($K))).") VALUES\n".implode(",\n",$Ao));}function
tableHelp($B,$jg=false){if(preg_match('~^sqlite_(seq|stat.)~',$B,$A))return"fileformat2.html#$A[1]tab";if(preg_match('~^sqlite(_temp)?_(master|schema)$~',$B))return"schematab.html";}function
checkConstraints($S){$i=get_val("SELECT sql FROM sqlite_master WHERE type = 'table' AND name = ".q($S),0,$this->conn);preg_match_all('~\s(?:CONSTRAINT\s+("(?:[^"]|"")*"|`(?:[^`]|``)*`|\[[^]]*]|\S+)\s+)?CHECK\s*(\(((?>[^()]+)|(?2))*\))~',$i,$bh,PREG_SET_ORDER);$I=[];foreach($bh
as$A){$Ab=trim(substr($A[2],1,-1));$I[$A[1]!=""?idf_unescape($A[1]):$Ab]=$Ab;}return$I;}function
allFields(){$I=[];if(min_version(3.16)){$K=get_rows('SELECT m.name AS tab, p.name AS field, p.type, p."notnull", p.pk AS '.idf_escape("primary")."
FROM sqlite_master m, pragma_table_".(min_version(3.31)?"x":"")."info(m.name) p
WHERE m.type IN ('table', 'view')".(min_version(3.31)?"
AND p.hidden != 1":"").(min_version(3.37)?"
AND m.name NOT IN (SELECT name FROM pragma_table_list WHERE type = 'shadow')":"")."
ORDER BY (m.name LIKE 'sqlite_%'), m.name, p.cid",$this->conn);foreach($K
as$J){$J["type"]=type_affinity($J["type"]);$J["null"]=!$J["notnull"];$I[$J["tab"]][]=$J;}}else$I=parent::allFields();return$I;}}function
idf_escape($u){return'"'.str_replace('"','""',$u).'"';}function
table($u){return
idf_escape($u);}function
get_databases($se){return[];}function
limit($G,$Z,$z,$_i=0,$Gl=" "){return" $G$Z".($z?$Gl."LIMIT $z".($_i?" OFFSET $_i":""):"");}function
limit1($S,$G,$Z,$Gl="\n"){return(preg_match('~^INTO~',$G)||get_val("SELECT sqlite_compileoption_used('ENABLE_UPDATE_DELETE_LIMIT')")?limit($G,$Z,1,0,$Gl):" $G WHERE rowid = (SELECT rowid FROM ".table($S).$Z.$Gl."LIMIT 1)");}function
db_collation($k,array$Hb){return
get_val("PRAGMA encoding");}function
logged_user(){return
get_current_user();}function
virtual_module($mm){return(preg_match('~^CREATE\s+VIRTUAL\s+TABLE\s+(?:IF\s+NOT\s+EXISTS\s+)?(?:"[^"]*+"|`[^`]*+`|\[[^\]]*+\]|[^\s(]+)\s+USING\s+([a-z0-9_]+)~i',$mm,$A)?$A[1]:"");}function
parse_comments($mm){$I=[];if(virtual_module($mm)!="")return$I;preg_match_all('~\'(?:[^\']|\'\')*\'|"(?:[^"]|"")*"|`(?:[^`]|``)*`|\[[^]]*]|--[^\n]*|/\*.*?\*/|[(),\n]|[^-/\'"`[(),\n]+|[-/]~s',$mm,$bh);$Jc=0;$Wh=[];$Dg="";$ji=true;foreach($bh[0]as$yn){if(preg_match('~^--~',$yn)){if($Jc==1&&!$ji){$B=($Dg=="("?"":($Dg==","?idx($Wh,count($Wh)-2):end($Wh)));if(is_string($B))$I[$B]=trim(substr($yn,2));}}elseif($yn=="\n")$ji=true;elseif(trim($yn)!=""&&!preg_match('~^/\*~',$yn)){$ji=false;$Dg=($Jc==1&&$yn==","?",":($Jc==0&&$yn=="("?"(":""));if($Dg)$Wh[]=false;elseif($Jc==1&&end($Wh)===false&&$yn!="("&&$yn!=")"){$Bk=preg_match('~^[\'"`[]~',$yn);$Ro=($Bk?idf_unescape($yn):preg_replace('~\s.*~s','',trim($yn)));$Wh[count($Wh)-1]=($Bk||!preg_match('~^(CONSTRAINT|PRIMARY|UNIQUE|CHECK|FOREIGN)$~i',$Ro)?$Ro:null);}$Jc+=($yn=="("?1:($yn==")"?-1:0));}}return$I;}function
tables_list(){return
get_key_vals("SELECT name, type FROM sqlite_master WHERE type IN ('table', 'view')".(min_version(3.37)?" AND name NOT IN (SELECT name FROM pragma_table_list WHERE type = 'shadow')":"")."
ORDER BY (name LIKE 'sqlite_%'), name");}function
count_tables(array$j){return[];}function
db_status(){$qj=get_val("PRAGMA page_size");$Be=get_val("PRAGMA freelist_count")*$qj;return["Data_length"=>get_val("PRAGMA page_count")*$qj-$Be,"Index_length"=>0,"Data_free"=>$Be,];}function
table_status($B="",$Yd=false){$I=[];$K=[];if(!$Yd&&$B==""){connection()->query("PRAGMA optimize = 0x10002");$K=get_key_vals("SELECT tbl, MAX(CAST(stat AS integer)) FROM sqlite_stat1 GROUP BY tbl");}foreach(get_rows("SELECT name AS Name, type AS Engine, sql, 'rowid' AS Oid, '' AS Auto_increment".(min_version(3.37)?", name IN (SELECT name FROM pragma_table_list WHERE type = 'shadow') AS dependent":"")." FROM sqlite_master WHERE type IN ('table', 'view') ".($B!=""?"AND name = ".q($B):"ORDER BY (name LIKE 'sqlite_%'), name"))as$J){if($J["Engine"]=="table"){$mm=preg_replace('~(?:\s|--[^\n]*|/\*.*?\*/)+$~s','',$J["sql"]);$Fm=preg_replace('~.*\)~s','',$mm);$J["Engine"]=virtual_module($J["sql"])?:(implode(", ",array_filter([(preg_match('~\bSTRICT\b~i',$Fm)?"STRICT":0),(preg_match('~\bWITHOUT\s+ROWID\b~i',$Fm)?"WITHOUT ROWID":0),]))?:"table");$J["Comment"]=idx(parse_comments($J["sql"]),"","");}unset($J["sql"]);$J["Rows"]=idx($K,$J["Name"],0);$I[$J["Name"]]=$J;}if(!$Yd){foreach(get_rows("SELECT * FROM sqlite_sequence".($B!=""?" WHERE name = ".q($B):""),null,"")as$J)$I[$J["name"]]["Auto_increment"]=$J["seq"];}return$I;}function
is_view(array$T){return$T["Engine"]=="view";}function
fk_support(array$T){return!get_val("SELECT sqlite_compileoption_used('OMIT_FOREIGN_KEY')");}function
type_affinity($V){$V=strtolower($V);return(preg_match('~int~i',$V)?"integer":(preg_match('~char|clob|text~i',$V)?"text":(preg_match('~blob~i',$V)?"blob":(preg_match('~real|floa|doub~i',$V)?"real":(preg_match('~any~i',$V)?"any":"numeric")))));}function
fields($S){$I=[];$mm=get_val("SELECT sql FROM sqlite_master WHERE type = 'table' AND name = ".q($S));$mk=["select"=>1,"where"=>1,"order"=>1];if(!preg_match('~^sqlite(_temp)?_(master|schema)$~',$S))$mk+=["insert"=>1,"update"=>1];$De=preg_match('~^fts\d+$~i',virtual_module($mm));$Ob=parse_comments($mm);foreach(get_rows("PRAGMA table_".(min_version(3.31)?"x":"")."info(".table($S).")")as$J){if($J["hidden"]==1)continue;$B=$J["name"];$V=strtolower($J["type"]);$l=$J["dflt_value"];preg_match('~^(.+?)\s*(?:\((.*)\))?$~s',$V,$Fj);$Bk=preg_match("~^'(?:[^']|'')*'$~",$l);$I[$B]=["field"=>$B,"type"=>($De?"text":($Fj?$Fj[1]:type_affinity($V))),"full_type"=>$V,"length"=>($De?"":idx($Fj,2,"")),"default"=>($Bk?idf_unescape($l):($l=="NULL"?null:$l)),"default_sql"=>($l!==null&&!$Bk&&$l!="NULL"&&!is_numeric($l)),"null"=>!$J["notnull"],"privileges"=>$mk,"primary"=>$J["pk"],"comment"=>idx($Ob,$B,""),];if($J["pk"]&&preg_match('~\bAUTOINCREMENT\b~i',$mm))$I[$B]["auto_increment"]=true;}$u='[(,]\s*(("[^"]*+")+|[a-z0-9_]+)';$Uk='(?:[^,()\']|\'[^\']*+\'|\([^)]*+\))*?';preg_match_all('~'.$u.'\s+text\b'.$Uk.'COLLATE\s+(\'[^\']+\'|[a-z0-9_]+)~i',$mm,$bh,PREG_SET_ORDER);foreach($bh
as$A){$B=idf_unescape($A[1]);if($I[$B])$I[$B]["collation"]=trim($A[3],"'");}preg_match_all('~'.$u.'\s'.$Uk.'GENERATED\s+ALWAYS\s+AS\s*\((.+?)\)\s+(STORED|VIRTUAL)~i',$mm,$bh,PREG_SET_ORDER);foreach($bh
as$A){$B=idf_unescape($A[1]);if($I[$B]){$I[$B]["default"]=$A[3];$I[$B]["generated"]=strtoupper($A[4]);}}return$I;}function
indexes($S,$h=null){$h=connection($h);$I=[];$mm=get_val("SELECT sql FROM sqlite_master WHERE type = 'table' AND name = ".q($S),0,$h);if(preg_match('~^fts\d+$~i',virtual_module($mm)))return[$S=>["type"=>"FULLTEXT","columns"=>array_keys(fields($S)),"lengths"=>[],"descs"=>[]]];if(preg_match('~\bPRIMARY\s+KEY\s*\((([^)"]+|"[^"]*"|`[^`]*`)++)~i',$mm,$A)){$I[""]=["type"=>"PRIMARY","columns"=>[],"lengths"=>[],"descs"=>[]];preg_match_all('~((("[^"]*+")+|(?:`[^`]*+`)+)|(\S+))(\s+(ASC|DESC))?(,\s*|$)~i',$A[1],$bh,PREG_SET_ORDER);foreach($bh
as$A){$I[""]["columns"][]=idf_unescape($A[2]).$A[4];$I[""]["descs"][]=(preg_match('~DESC~i',$A[5])?'1':null);}}if(!$I){foreach(get_rows("PRAGMA table_info(".table($S).")",$h)as$J){if($J["pk"])$I[""]=["type"=>"PRIMARY","columns"=>[$J["name"]],"lengths"=>[],"descs"=>[null]];}}$um=get_key_vals("SELECT name, sql FROM sqlite_master WHERE type = 'index' AND tbl_name = ".q($S),$h);foreach(get_rows("PRAGMA index_list(".table($S).")",$h)as$J){$B=$J["name"];$v=["type"=>($J["unique"]?"UNIQUE":"INDEX")];$v["lengths"]=[];$v["descs"]=[];foreach(get_rows("PRAGMA index_info(".idf_escape($B).")",$h)as$ll){$v["columns"][]=$ll["name"];$v["descs"][]=null;}if(preg_match('~^CREATE( UNIQUE)? INDEX '.preg_quote(idf_escape($B).' ON '.idf_escape($S),'~').' \((.*)\)$~i',$um[$B],$Ok)){preg_match_all('/("[^"]*+")+( DESC)?/',$Ok[2],$bh);foreach($bh[2]as$x=>$X){if($X)$v["descs"][$x]='1';}}if(!$I[""]||$v["type"]!="UNIQUE"||$v["columns"]!=$I[""]["columns"]||$v["descs"]!=$I[""]["descs"]||!preg_match("~^sqlite_~",$B))$I[$B]=$v;}return$I;}function
foreign_keys($S){$I=[];foreach(get_rows("PRAGMA foreign_key_list(".table($S).")")as$J){$q=&$I[$J["id"]];if(!$q)$q=$J;$q["source"][]=$J["from"];$q["target"][]=$J["to"];}return$I;}function
view($B){return["select"=>preg_replace('~^(?:[^`"[]+|`[^`]*`|"[^"]*")* AS\s+(?=\S)~iU','',get_val("SELECT sql FROM sqlite_master WHERE type = 'view' AND name = ".q($B)))];}function
collations(){return(isset($_GET["create"])?get_vals("PRAGMA collation_list",1):[]);}function
information_schema($k,$L=""){return
false;}function
error(){return
h(connection()->error);}function
check_sqlite_name($B){$Ud="db|sdb|sqlite";$jo=(connection()->extension=="PDO_SQLite"&&PHP_VERSION_ID>=80100?"file:[^?#%\\0]+\\.($Ud)(\\?[^\\0]*)?|":"");if(!preg_match("~^($jo(?!file:)[^\\0]*\\.($Ud))\\z~",$B)){connection()->error=sprintf('Please use one of these file extensions: %s.',str_replace("|",", ",$Ud));return
false;}return
true;}function
file_from_uri($B){return(preg_match('~^file:(//[^/]*)?(/(?=[a-zA-Z]:))?([^?]*)~',$B,$A)?$A[3]:$B);}function
create_database($k,$Gb){if(file_exists(file_from_uri($k))){connection()->error='File exists.';return
false;}if(!check_sqlite_name($k))return
false;try{$_=new
Db();$_->attach(server_parts(["path"=>$k]),'','');}catch(\Exception$Kd){connection()->error=$Kd->getMessage();return
false;}$_->query('PRAGMA encoding = "UTF-8"');$_->query('CREATE TABLE adminer (i)');$_->query('DROP TABLE adminer');return
true;}function
drop_databases(array$j){connection()->attach(server_parts(["path"=>":memory:"]),'','');foreach($j
as$k){if(!check_sqlite_name($k))return
false;if(!@unlink(file_from_uri($k))){connection()->error='File exists.';return
false;}}return
true;}function
rename_database($B,$Gb){if(!check_sqlite_name($B))return
false;connection()->attach(server_parts(["path"=>":memory:"]),'','');connection()->error='File exists.';return@rename(file_from_uri(DB),file_from_uri($B));}function
auto_increment(){return" PRIMARY KEY AUTOINCREMENT";}function
alter_table($S,$B,array$o,array$ue,$f,$xd,$Gb,$La,$Cj){$mo=($S==""||$ue||$xd||$f!==null);foreach($o
as$n){if($n[0]!=""||!$n[1]||$n[2]||$n[1][5]){$mo=true;break;}}$b=[];$jj=[];foreach($o
as$n){if($n[1]){$b[]=($mo?$n[1]:"ADD ".implode($n[1]));if($n[0]!="")$jj[$n[0]]=$n[1][0];}}if(!$mo){foreach($b
as$X){if(!queries("ALTER TABLE ".table($S)." $X"))return
false;}if($S!=$B&&!queries("ALTER TABLE ".table($S)." RENAME TO ".table($B)))return
false;}elseif(!recreate_table($S,$B,$b,$jj,$ue,$La,[],"","",$xd,$f))return
false;if($La){queries("BEGIN");queries("UPDATE sqlite_sequence SET seq = $La WHERE name = ".q($B));if(!connection()->affected_rows)queries("INSERT INTO sqlite_sequence (name, seq) VALUES (".q($B).", $La)");queries("COMMIT");}return
true;}function
recreate_table($S,$B,array$o,array$jj,array$ue,$La="",$w=[],$fd="",$la="",$xd="",$f=null){if($S!=""){if(!$o){foreach(fields($S)as$x=>$n){if($w)$n["auto_increment"]=0;$o[]=process_field($n,$n);$jj[$x]=idf_escape($x);}}$ik=false;foreach($o
as$n){if($n[6])$ik=true;}$hd=[];foreach($w
as$x=>$X){if($X[2]=="DROP"){$hd[$X[1]]=true;unset($w[$x]);}}foreach(indexes($S)as$rg=>$v){$e=[];foreach($v["columns"]as$x=>$d){if(!$jj[$d])continue
2;$e[]=$jj[$d].($v["descs"][$x]?" DESC":"");}if(!$hd[$rg]){if($v["type"]!="PRIMARY"||!$ik)$w[]=[$v["type"],$rg,$e];}}foreach($w
as$x=>$X){if($X[0]=="PRIMARY"){unset($w[$x]);$ue[]="  PRIMARY KEY (".implode(", ",$X[2]).")";}elseif(preg_match('~^sqlite_autoindex_~',$X[1])){unset($w[$x]);$ue[]="  UNIQUE (".implode(", ",$X[2]).")";}}foreach(foreign_keys($S)as$rg=>$q){foreach($q["source"]as$x=>$d){if(!$jj[$d])continue
2;$q["source"][$x]=idf_unescape($jj[$d]);}if(!isset($ue[" $rg"]))$ue[]=" ".format_foreign_key($q);}queries("PRAGMA foreign_keys = 0");queries("PRAGMA legacy_alter_table = 1");queries("BEGIN");}$nb=[];$Ob=[];foreach($o
as$n){if(preg_match('~GENERATED~',$n[3]))unset($jj[array_search($n[0],$jj)]);if(preg_match("~^ COMMENT ('.*')$~s",$n[5],$A))$Ob[count($nb)]=idf_unescape($A[1]);unset($n[5]);$nb[]="  ".implode($n);}$nb=array_merge($nb,array_values(array_filter($ue)));foreach(driver()->checkConstraints($S)as$x=>$rb){if($x!=$fd)$nb[]=" ".($x!=$rb?" CONSTRAINT ".idf_escape($x):"")." CHECK ($rb)";}if($la)$nb[]="  $la";$jn=($S!=""&&$S==$B?"adminer_$B":$B);if($S!=""&&(!$xd||$f===null)){$Q=table_status1($S);$xd=$xd?:idx($Q,"Engine");$f=($f===null?idx($Q,"Comment",""):$f);}$Qg=function($ln){return($ln!=""?" -- ".preg_replace('~[\r\n]+~',' ',$ln):"");};$i="CREATE TABLE ".table($jn)." (".$Qg($f)."\n";foreach($nb
as$s=>$mb)$i
.=$mb.($s<count($nb)-1?",":"").$Qg(idx($Ob,$s))."\n";if(!queries("$i)".($xd!="table"&&in_array($xd,driver()->engines())?" $xd":"")))return
false;if($S!=""){if($jj&&!queries("INSERT INTO ".table($jn)." (".implode(", ",$jj).") SELECT ".implode(", ",array_map('Adminer\idf_escape',array_keys($jj)))." FROM ".table($S)))return
false;$Mn=[];foreach(triggers($S)as$Kn=>$rn){$In=trigger($Kn,$S);$Mn[]="CREATE TRIGGER ".idf_escape($Kn)." ".implode(" ",$rn)." ON ".table($B)."\n$In[Statement]";}$La=$La?"":get_val("SELECT seq FROM sqlite_sequence WHERE name = ".q($S));if(!queries("DROP TABLE ".table($S))||($S==$B&&!queries("ALTER TABLE ".table($jn)." RENAME TO ".table($B)))||!alter_indexes($B,$w))return
false;if($La)queries("UPDATE sqlite_sequence SET seq = $La WHERE name = ".q($B));foreach($Mn
as$In){if(!queries($In))return
false;}if(get_rows("PRAGMA foreign_key_check(".table($B).")")){connection()->error="FOREIGN KEY constraint failed";return
false;}queries("COMMIT");queries("PRAGMA foreign_keys = 1");queries("PRAGMA legacy_alter_table = 0");}return
true;}function
index_sql($S,$V,$B,$e){return"CREATE $V ".($V!="INDEX"?"INDEX ":"").idf_escape($B!=""?$B:uniqid($S."_"))." ON ".table($S)." $e";}function
alter_indexes($S,$b){foreach($b
as$hk){if($hk[0]=="PRIMARY")return
recreate_table($S,$S,[],[],[],"",$b);}foreach(array_reverse($b)as$X){if(!queries($X[2]=="DROP"?"DROP INDEX ".idf_escape($X[1]):index_sql($S,$X[0],$X[1],"(".implode(", ",$X[2]).")")))return
false;}return
true;}function
truncate_tables(array$U){return
apply_queries("DELETE FROM",$U);}function
drop_views(array$Fo){return
apply_queries("DROP VIEW",$Fo);}function
drop_tables(array$U){return
apply_queries("DROP TABLE",$U);}function
move_tables(array$U,array$Fo,$fn){return
false;}function
trigger($B,$S){if($B=="")return["Statement"=>"BEGIN\n\t;\nEND"];$u='(?:[^`"\s]+|`[^`]*`|"[^"]*")+';$Ln=trigger_options();preg_match("~^CREATE\\s+TRIGGER\\s*$u\\s*(".implode("|",$Ln["Timing"]).")\\s+([a-z]+)(?:\\s+OF\\s+($u))?\\s+ON\\s*$u\\s*(?:FOR\\s+EACH\\s+ROW\\s+)?(.*)~is",get_val("SELECT sql FROM sqlite_master WHERE type = 'trigger' AND name = ".q($B)),$A);if(!$A)return[];$vi=$A[3];return["Timing"=>strtoupper($A[1]),"Event"=>strtoupper($A[2]).($vi?" OF":""),"Of"=>idf_unescape($vi),"Trigger"=>$B,"Statement"=>$A[4],];}function
triggers($S){$I=[];$Ln=trigger_options();foreach(get_rows("SELECT * FROM sqlite_master WHERE type = 'trigger' AND tbl_name = ".q($S))as$J){preg_match('~^CREATE\s+TRIGGER\s*(?:[^`"\s]+|`[^`]*`|"[^"]*")+\s*('.implode("|",$Ln["Timing"]).')\s*(.*?)\s+ON\b~i',$J["sql"],$A);$I[$J["name"]]=[$A[1],$A[2]];}return$I;}function
trigger_options(){return["Timing"=>["BEFORE","AFTER","INSTEAD OF"],"Event"=>["INSERT","UPDATE","UPDATE OF","DELETE"],"Type"=>["FOR EACH ROW"],];}function
last_id($H){return
get_val("SELECT LAST_INSERT_ROWID()");}function
explain(Db$g,$G){return$g->query("EXPLAIN QUERY PLAN $G");}function
found_rows(array$T,array$Z){}function
types($Ud=false){return[];}function
create_sql($S,$La,$Dm){$I=get_val("SELECT sql FROM sqlite_master WHERE type IN ('table', 'view') AND name = ".q($S));foreach(indexes($S)as$B=>$v){if($B==''||$v['type']=='FULLTEXT')continue;$I
.=";\n\n".index_sql($S,$v['type'],$B,"(".implode(", ",array_map('Adminer\idf_escape',$v['columns'])).")");}return$I;}function
truncate_sql($S){return"DELETE FROM ".table($S);}function
use_sql($wc,$Dm=""){return"";}function
trigger_sql($S){return
implode(get_vals("SELECT sql || ';;\n' FROM sqlite_master WHERE type = 'trigger' AND tbl_name = ".q($S)));}function
show_variables(){$I=[];foreach(get_rows("PRAGMA pragma_list")as$J){$B=$J["name"];if($B!="pragma_list"&&$B!="compile_options"){$I[$B]=[$B,''];foreach(get_rows("PRAGMA $B")as$J)$I[$B][1].=implode(", ",$J)."\n";}}return$I;}function
show_status(){$I=[];foreach(get_vals("PRAGMA compile_options")as$Si)$I[]=explode("=",$Si,2)+['',''];return$I;}function
convert_field(array$n){}function
unconvert_field(array$n,$I){return$I;}function
support($Zd){return
preg_match('~^(check|columns|comment|database|drop_col|dump|fast_status|indexes|descidx|move_col|sql|status|table|transaction_ddl|trigger|variables|view|view_trigger)$~',$Zd);}}add_driver("mssql","MS SQL");if(isset($_GET["mssql"])){define('Adminer\DRIVER',"mssql");if(extension_loaded("sqlsrv")&&$_GET["ext"]!="pdo"){class
Db
extends
SqlDb{var$extension="SQLSRV";var$timeout=0;private$link,$result,$warnings,$transaction=false;private$query_timeout=0;private
function
get_error(){$this->error="";foreach(sqlsrv_errors()as$m){$this->errno=$m["code"];$this->error
.="$m[message]\n";}$this->error=rtrim($this->error);}function
attach(array$N,$W,#[\SensitiveParameter]
$E){sqlsrv_configure("WarningsReturnAsErrors",0);$Vb=["UID"=>$W,"PWD"=>$E,"CharacterSet"=>"UTF-8","ReturnDatesAsStrings"=>true];if(isset($_GET["sql"])&&!self::$instance)$Vb["MultipleActiveResultSets"]=false;$wm=adminer()->connectSsl();if(isset($wm["Encrypt"]))$Vb["Encrypt"]=$wm["Encrypt"];if(isset($wm["TrustServerCertificate"]))$Vb["TrustServerCertificate"]=$wm["TrustServerCertificate"];$k=adminer()->database();if($k!="")$Vb["Database"]=$k;$Uj=$N["port"];$this->link=@sqlsrv_connect($N["host"].($Uj?",$Uj":""),$Vb);if($this->link){$Of=sqlsrv_server_info($this->link);$this->server_info=$Of['SQLServerVersion'];}else$this->get_error();return($this->link?'':$this->error);}function
quote($R){return
unicode_prefix($R)."'".str_replace("'","''",$R)."'";}function
select_db($wc){return$this->query(use_sql($wc));}function
query($G,$Un=false){$H=$this->execute($G);$this->error="";if(!$H){$this->get_error();return
false;}return$this->store_result($H);}function
multi_query($G){$this->result=$this->execute($G);$this->error="";if(!$this->result){$this->get_error();return
false;}return
true;}private
function
execute($G){return
adminer()->executeQuery($G,function()use($G){return
sqlsrv_query($this->link,$G,[],$this->options());});}private
function
options(){$I=["QueryTimeout"=>($this->timeout?:$this->query_timeout)];$this->timeout=0;return$I;}function
timeout($Lh){$this->query_timeout=(int)ceil($Lh/1000);return
true;}function
store_result($H=null){if(!$H)$H=$this->result;if(!$H)return
false;$this->warnings=sqlsrv_errors(SQLSRV_ERR_WARNINGS);if(sqlsrv_field_metadata($H))return
new
Result($H);$this->affected_rows=sqlsrv_rows_affected($H);return
true;}function
next_result(){if(!$this->result)return
false;$I=sqlsrv_next_result($this->result);if($I===false){$this->get_error();$this->result=null;return
true;}return!!$I;}function
warnings(){$I=[];foreach((array)$this->warnings
as$Io)$I[]=$Io["message"];return$I;}function
inTransaction(){return$this->transaction||(isset($_GET["sql"])&&get_val("SELECT @@TRANCOUNT",0,$this));}private
function
transaction_command($G,$r){return
adminer()->executeQuery($G,function()use($r){return$r($this->link);});}function
begin(){$this->transaction=$this->transaction_command("BEGIN",'sqlsrv_begin_transaction');if(!$this->transaction)$this->get_error();return$this->transaction;}function
commit(){if($this->transaction&&!$this->transaction_command("COMMIT",'sqlsrv_commit')){$this->get_error();return
false;}$this->transaction=false;return
true;}function
rollback(){if(!$this->transaction&&isset($_GET["sql"]))return!!$this->query("IF @@TRANCOUNT > 0 ROLLBACK");if($this->transaction&&!$this->transaction_command("ROLLBACK",'sqlsrv_rollback')){$this->get_error();return
false;}$this->transaction=false;return
true;}}class
Result{var$num_rows;private$result,$offset=0,$fields;function
__construct($H){$this->result=$H;}function
fetch_assoc(){return
sqlsrv_fetch_array($this->result,SQLSRV_FETCH_ASSOC);}function
fetch_row(){return
sqlsrv_fetch_array($this->result,SQLSRV_FETCH_NUMERIC);}function
fetch_field(){if(!$this->fields)$this->fields=sqlsrv_field_metadata($this->result);$Tn=[-155=>"datetimeoffset","time",-152=>"xml","varbinary","sql_variant",-11=>"uniqueidentifier","ntext","nvarchar","nchar","bit","tinyint","bigint","image","varbinary","binary","text",1=>"char","numeric","decimal","int","smallint","float","real","float",12=>"varchar",91=>"date","time","datetime",];$n=$this->fields[$this->offset++];$I=new
\stdClass;$I->name=$n["Name"];$I->native_type=idx($Tn,$n["Type"],"");return$I;}}function
last_id($H){return(string)get_val("SELECT SCOPE_IDENTITY()");}function
explain(Db$g,$G){$g->query("SET SHOWPLAN_ALL ON");$I=$g->query($G);$g->query("SET SHOWPLAN_ALL OFF");return$I;}}else{abstract
class
MssqlDb
extends
PdoDb{function
quote($R){return
unicode_prefix($R).parent::quote($R);}function
select_db($wc){return$this->query(use_sql($wc));}function
lastInsertId(){return$this->pdo->lastInsertId();}function
inTransaction(){return
parent::inTransaction()||(isset($_GET["sql"])&&get_val("SELECT @@TRANCOUNT"));}function
rollback(){return(parent::inTransaction()||!isset($_GET["sql"])?parent::rollback():!!$this->query("IF @@TRANCOUNT > 0 ROLLBACK"));}function
warnings(){$H=$this->multi;if(!is_object($H))return[];$m=$H->errorInfo();return[(string)$m[2]];}}function
last_id($H){return
connection()->lastInsertId();}function
explain(Db$g,$G){}if(extension_loaded("pdo_sqlsrv")){class
Db
extends
MssqlDb{var$extension="PDO_SQLSRV";var$timeout=0;private$query_timeout=0;function
attach(array$N,$W,#[\SensitiveParameter]
$E){$Uj=$N["port"];$jd="sqlsrv:Server=$N[host]".($Uj?",$Uj":"").(isset($_GET["sql"])&&!self::$instance?";MultipleActiveResultSets=0":"");$wm=adminer()->connectSsl();foreach(["Encrypt","TrustServerCertificate"]as$x){if(isset($wm[$x]))$jd
.=";$x=".($wm[$x]?1:0);}return$this->dsn($jd,$W,$E,[\PDO::SQLSRV_ATTR_DIRECT_QUERY=>true]);}function
query($G,$Un=false){if(!$this->timeout)return
parent::query($G,$Un);$this->pdo->setAttribute(\PDO::SQLSRV_ATTR_QUERY_TIMEOUT,$this->timeout);$this->timeout=0;$I=parent::query($G,$Un);$this->pdo->setAttribute(\PDO::SQLSRV_ATTR_QUERY_TIMEOUT,$this->query_timeout);return$I;}function
timeout($Lh){$this->query_timeout=(int)ceil($Lh/1000);return$this->pdo->setAttribute(\PDO::SQLSRV_ATTR_QUERY_TIMEOUT,$this->query_timeout);}}}elseif(extension_loaded("pdo_dblib")){class
Db
extends
MssqlDb{var$extension="PDO_DBLIB";function
attach(array$N,$W,#[\SensitiveParameter]
$E){$Uj=$N["port"];$em=$N["socket"];$Ui=[1001=>0,1002=>true,];$I=$this->dsn("dblib:charset=utf8;host=$N[host]".($Uj!=""?";port=$Uj":($em!=""?";unix_socket=$em":"")),$W,$E,$Ui);if(!$I){$this->query("SET ANSI_NULLS, QUOTED_IDENTIFIER, CONCAT_NULL_YIELDS_NULL, ANSI_WARNINGS, ANSI_PADDING ON");$this->server_info=get_val("SELECT CAST(SERVERPROPERTY('ProductVersion') AS varchar(20))",0,$this);}return$I;}}}}class
Driver
extends
SqlDriver{static$extensions=["SQLSRV","PDO_SQLSRV","PDO_DBLIB"];static$jush="mssql";static$serverSocket=true;var$insertFunctions=["date|time"=>"getdate"];var$editFunctions=["int|decimal|real|float|money|datetime"=>"+/-","char|text"=>"+",];var$functions=["len","lower","round","upper"];var$grouping=["avg","count","count distinct","max","min","sum"];var$generated=["PERSISTED","VIRTUAL"];var$onActions="NO ACTION|CASCADE|SET NULL|SET DEFAULT";var$inout="|OUTPUT";function
operators($Nm){return["=","<",">","<=",">=","!=","LIKE","LIKE %%","IN","BETWEEN","IS NULL","NOT LIKE","NOT IN","IS NOT NULL"];}static
function
connect($N,$W,#[\SensitiveParameter]
$E){if($N=="")$N="localhost:1433";return
parent::connect($N,$W,$E);}function
select($S,array$M,array$Z,array$Oe,array$C=[],$z=1,$D=0,$jk=false){if($D&&!$C)$C=["(SELECT NULL)"];return
parent::select($S,$M,$Z,$Oe,$C,$z,$D,$jk);}function
__construct(Db$g){parent::__construct($g);$this->types=['Numbers'=>["tinyint"=>3,"smallint"=>5,"int"=>10,"bigint"=>20,"bit"=>1,"decimal"=>0,"numeric"=>0,"real"=>12,"float"=>53,"smallmoney"=>10,"money"=>20,"vector"=>0,],'Date and time'=>["date"=>10,"smalldatetime"=>19,"datetime"=>23,"datetime2"=>19,"time"=>8,"datetimeoffset"=>26],'Strings'=>["char"=>8000,"varchar"=>8000,"text"=>2147483647,"nchar"=>4000,"nvarchar"=>4000,"ntext"=>1073741823,"uniqueidentifier"=>36,"xml"=>2147483647,"json"=>2147483647,"sql_variant"=>8000,"hierarchyid"=>892,],'Binary'=>["binary"=>8000,"varbinary"=>8000,"image"=>2147483647],'Geometry'=>["geometry"=>0,"geography"=>0],];}function
types(){$ao=$this->unknownTypes();return
parent::types()+array_fill_keys($ao,0);}function
structuredTypes(){$ao=$this->unknownTypes();return
array_merge(parent::structuredTypes(),$ao);}private
function
unknownTypes(){static$I;if($I===null){$I=[];$Tn=array_flip(get_vals("SELECT name FROM sys.types WHERE is_user_defined = 0 ORDER BY name"));if($Tn){foreach($this->types
as$Oe=>$Re){foreach($Re
as$V=>$y){if(isset($Tn[$V]))unset($Tn[$V]);else
unset($this->types[$Oe][$V]);}if(!$this->types[$Oe])unset($this->types[$Oe]);}$I=array_keys($Tn);}}return$I;}function
typeName(\stdClass$n){return
idx((array)$n,'sqlsrv:decl_type',parent::typeName($n));}function
insertUpdate($S,array$K,array$hk){$o=fields($S);$fo=[];$Z=[];$O=reset($K);$e="c".implode(", c",range(1,count($O)));$eb=0;$Uf=[];foreach($O
as$x=>$X){$eb++;$B=idf_unescape($x);if(!$o[$B]["auto_increment"])$Uf[$x]="c$eb";if(isset($hk[$B]))$Z[]="$x = c$eb";else$fo[]="$x = c$eb";}$Ao=[];foreach($K
as$O)$Ao[]="(".implode(", ",$O).")";if($Z){$xf=queries("SET IDENTITY_INSERT ".table($S)." ON");$I=queries("MERGE ".table($S)." USING (VALUES\n\t".implode(",\n\t",$Ao)."\n) AS source ($e) ON ".implode(" AND ",$Z).($fo?"\nWHEN MATCHED THEN UPDATE SET ".implode(", ",$fo):"")."\nWHEN NOT MATCHED THEN INSERT (".implode(", ",array_keys($xf?$O:$Uf)).") VALUES (".($xf?$e:implode(", ",$Uf)).");");if($xf)queries("SET IDENTITY_INSERT ".table($S)." OFF");}else$I=queries("INSERT INTO ".table($S)." (".implode(", ",array_keys($O)).") VALUES\n".implode(",\n",$Ao));return$I;}function
begin(){remember_query("BEGIN TRANSACTION");return$this->conn->begin();}function
slowQuery($G,$qn){if($this->conn->extension!="PDO_DBLIB"){$this->conn->timeout=$qn;return$G;}}function
convertSearch($u,array$X,array$n){return
convert_field($n)?:(preg_match('~^(bit|n?text|xml|json|vector|uniqueidentifier|sql_variant|hierarchyid|geography|geometry)$~',$n["type"])?"CAST($u AS nvarchar(max))":$u);}function
quoteBinary($nl){return"0x".bin2hex($nl);}function
warnings(){$I=[];foreach($this->conn->warnings()as$th){$th=trim(preg_replace('~^(\[[^]]+])+~','',$th));if($th!="")$I[]=$th;}return
nl_br(h(implode("\n",$I)));}function
tableHelp($B,$jg=false){$Rg=["sys"=>"catalog-views/sys-","INFORMATION_SCHEMA"=>"information-schema-views/",];$_=$Rg[get_schema()];if($_)return"relational-databases/system-$_".preg_replace('~_~','-',strtolower($B))."-transact-sql";}function
quoteStart(){return'\[|'.parent::quoteStart();}function
quoteEnd($P){return($P=='['?'(]])|](?!\z)':parent::quoteEnd($P));}function
isSystem($k,$L=""){return($L!=""?information_schema($k,$L)||preg_match('~^(guest|db_(owner|accessadmin|securityadmin|ddladmin|backupoperator|(deny)?data(reader|writer)))$~',$L):in_array($k,["master","tempdb","model","msdb"]));}}function
unicode_prefix($R){return(strlen($R)!=utf8_length($R)?"N":"");}function
idf_escape($u){return"[".str_replace("]","]]",$u)."]";}function
table($u){return($_GET["ns"]!=""?idf_escape($_GET["ns"]).".":"").idf_escape($u);}function
get_databases($se){return
get_vals("SELECT name FROM sys.databases WHERE name NOT IN ('master', 'tempdb', 'model', 'msdb')");}function
limit($G,$Z,$z,$_i=0,$Gl=" "){return($_i?" $G$Z$Gl"."OFFSET $_i ROWS FETCH NEXT $z ROWS ONLY":($z?" TOP ($z)":"")." $G$Z");}function
limit1($S,$G,$Z,$Gl="\n"){return
limit($G,$Z,1,0,$Gl);}function
db_collation($k,array$Hb){static$I;if($I===null)$I=get_key_vals("SELECT name, collation_name FROM sys.databases");return$I[$k];}function
logged_user(){return
get_val("SELECT SUSER_NAME()");}function
tables_list(){return
get_key_vals("SELECT name, type_desc FROM sys.all_objects WHERE schema_id = SCHEMA_ID(".q(get_schema()).") AND type IN ('S', 'U', 'V') ORDER BY name");}function
count_tables(array$j){$I=[];foreach($j
as$k){connection()->select_db($k);$I[$k]=get_val("SELECT COUNT(*) FROM INFORMATION_SCHEMA.TABLES");}return$I;}function
table_status($B="",$Yd=false){$I=[];$cm=[];foreach(($Yd?[]:get_rows("SELECT object_id, SUM(CASE WHEN index_id < 2 THEN row_count ELSE 0 END) AS [Rows],
SUM(CASE WHEN index_id < 2 THEN used_page_count ELSE 0 END) * 8192 AS Data_length,
SUM(CASE WHEN index_id > 1 THEN used_page_count ELSE 0 END) * 8192 AS Index_length,
SUM(reserved_page_count - used_page_count) * 8192 AS Data_free
FROM sys.dm_db_partition_stats".($B!=""?"
WHERE object_id = OBJECT_ID(".q(table($B)).")":"")."
GROUP BY object_id",null,""))as$J){$ui=$J["object_id"];unset($J["object_id"]);$cm[$ui]=$J;}foreach(get_rows("SELECT ao.object_id, ao.name AS Name, ao.type_desc AS Engine,
	(SELECT cast(value as varchar(max)) FROM fn_listextendedproperty('MS_Description', 'SCHEMA', schema_name(schema_id), 'TABLE', ao.name, null, null)) AS Comment,
	CASE WHEN EXISTS (SELECT 1 FROM sys.indexes i WHERE i.object_id = ao.object_id AND i.is_disabled = 1) THEN 1 END AS invalid_index
FROM sys.all_objects AS ao
WHERE schema_id = SCHEMA_ID(".q(get_schema()).") AND type IN ('S', 'U', 'V') ".($B!=""?"AND name = ".q($B):"ORDER BY name"))as$J){$ui=$J["object_id"];unset($J["object_id"]);$I[$J["Name"]]=$J+idx($cm,$ui,[]);}return$I;}function
is_view(array$T){return$T["Engine"]=="VIEW";}function
fk_support(array$T){return
true;}function
type_length($V,array$J){return(preg_match("~char|binary~",$V)?($J["max_length"]==-1?"max":intval($J["max_length"])/($V[0]=='n'?2:1)):($V=="decimal"?"$J[precision],$J[scale]":(preg_match('~^(datetime2|datetimeoffset|time)$~',$V)?$J["scale"]:($V=="vector"?(intval($J["max_length"])-8)/4:""))));}function
fields($S){$Ob=get_key_vals("SELECT objname, cast(value as varchar(max)) FROM fn_listextendedproperty('MS_DESCRIPTION', 'schema', ".q(get_schema()).", 'table', ".q($S).", 'column', NULL)");$I=[];$Om=get_val("SELECT object_id FROM sys.all_objects WHERE schema_id = SCHEMA_ID(".q(get_schema()).") AND type IN ('S', 'U', 'V') AND name = ".q($S));foreach(get_rows("SELECT c.max_length, c.precision, c.scale, c.name, c.is_nullable, c.is_identity, c.collation_name,
	COALESCE(bt.name, t.name) type, d.definition [default], d.name default_constraint, i.is_primary_key
FROM sys.all_columns c
JOIN sys.types t ON c.user_type_id = t.user_type_id
LEFT JOIN sys.types bt ON t.system_type_id = bt.user_type_id AND t.is_user_defined = 1
LEFT JOIN sys.default_constraints d ON c.default_object_id = d.object_id
LEFT JOIN sys.index_columns ic ON c.object_id = ic.object_id AND c.column_id = ic.column_id
LEFT JOIN sys.indexes i ON ic.object_id = i.object_id AND ic.index_id = i.index_id
WHERE c.object_id = ".q($Om))as$J){$V=$J["type"];$y=type_length($V,$J);$l=$J["default"];$Dc=false;if(preg_match("~^\\(N?('(?:[^']|'')*')\\)$~s",$l,$A))$l=idf_unescape($A[1]);elseif(preg_match('~^\(\(([-+]?[\d.]+)\)\)$~',$l,$A))$l=$A[1];elseif($l!==null){$l=preg_replace('~^\((.*)\)$~s','\1',$l);$Dc=true;}$I[$J["name"]]=["field"=>$J["name"],"full_type"=>$V.($y!=""?"($y)":""),"type"=>$V,"length"=>$y,"default"=>$l,"default_sql"=>$Dc,"default_constraint"=>$J["default_constraint"],"null"=>$J["is_nullable"],"auto_increment"=>$J["is_identity"],"collation"=>$J["collation_name"],"privileges"=>($V=="timestamp"?["select"=>1,"where"=>1,"order"=>1]:["insert"=>1,"select"=>1,"update"=>1,"where"=>1,"order"=>1]),"primary"=>$J["is_primary_key"],"comment"=>$Ob[$J["name"]],];}foreach(get_rows("SELECT * FROM sys.computed_columns WHERE object_id = ".q($Om))as$J){$I[$J["name"]]["generated"]=($J["is_persisted"]?"PERSISTED":"VIRTUAL");$I[$J["name"]]["default"]=$J["definition"];}return$I;}function
indexes($S,$h=null){$I=[];foreach(get_rows("SELECT i.name, key_ordinal, is_unique, is_primary_key, is_disabled, c.name AS column_name, is_descending_key
FROM sys.indexes i
INNER JOIN sys.index_columns ic ON i.object_id = ic.object_id AND i.index_id = ic.index_id
INNER JOIN sys.columns c ON ic.object_id = c.object_id AND ic.column_id = c.column_id
WHERE OBJECT_NAME(i.object_id) = ".q($S),$h)as$J){$B=$J["name"];$I[$B]["type"]=($J["is_primary_key"]?"PRIMARY":($J["is_unique"]?"UNIQUE":"INDEX"));$I[$B]["lengths"]=[];$I[$B]["invalid"]=!!$J["is_disabled"];$I[$B]["columns"][$J["key_ordinal"]]=$J["column_name"];$I[$B]["descs"][$J["key_ordinal"]]=($J["is_descending_key"]?'1':null);}return$I;}function
view($B){return["select"=>preg_replace('~^(?:[^[]|\[[^]]*])*\s+AS\s+~isU','',get_val("SELECT VIEW_DEFINITION FROM INFORMATION_SCHEMA.VIEWS WHERE TABLE_SCHEMA = SCHEMA_NAME() AND TABLE_NAME = ".q($B)))];}function
collations(){$I=[];foreach(get_vals("SELECT name FROM fn_helpcollations()")as$Gb)$I[preg_replace('~_.*~','',$Gb)][]=$Gb;return$I;}function
information_schema($k,$L=""){return
in_array($L!=""?$L:get_schema(),["INFORMATION_SCHEMA","sys"]);}function
error(){return
nl_br(h(preg_replace('~^(\[[^]]*])+~m','',connection()->error)));}function
create_database($k,$Gb){return
queries("CREATE DATABASE ".idf_escape($k).(preg_match('~^[a-z0-9_]+$~i',$Gb)?" COLLATE $Gb":""));}function
drop_databases(array$j){return!!queries("DROP DATABASE ".implode(", ",array_map('Adminer\idf_escape',$j)));}function
rename_database($B,$Gb){if(preg_match('~^[a-z0-9_]+$~i',$Gb))queries("ALTER DATABASE ".idf_escape(DB)." COLLATE $Gb");queries("ALTER DATABASE ".idf_escape(DB)." MODIFY NAME = ".idf_escape($B));return
true;}function
auto_increment(){return" IDENTITY".($_POST["Auto_increment"]!=""?"(".number($_POST["Auto_increment"]).",1)":"")." PRIMARY KEY";}function
alter_table($S,$B,array$o,array$ue,$f,$xd,$Gb,$La,$Cj){$b=[];$Ob=[];$fj=fields($S);foreach($o
as$n){$d=idf_escape($n[0]);$X=$n[1];if(!$X)$b["DROP"][]=" COLUMN $d";else{$dj=idx($fj[$n[0]],"comment");if($X[5]!=($dj!=""?" COMMENT ".q($dj):""))$Ob[idf_unescape($X[0])]=[$dj!="",substr($X[5],9)];unset($X[5]);if(preg_match('~ AS ~',$X[3]))unset($X[1],$X[2]);if($n[0]=="")$b["ADD"][]="\n  ".implode("",$X).($S==""?str_replace(" FOREIGN KEY ($X[0])","",$ue[$X[0]]):"");else{$l=$X[3];unset($X[3]);unset($X[6]);if($d!=$X[0])queries("EXEC sp_rename ".q(table($S).".$d").", ".q(idf_unescape($X[0])).", 'COLUMN'");$b["ALTER COLUMN ".implode("",$X)][]="";$ej=$fj[$n[0]];if(default_value($ej)!=$l){if($ej["default"]!==null)$b["DROP"][]=" ".idf_escape($ej["default_constraint"]);if($l)$b["ADD"][]="\n $l FOR $d";}}}}if($S==""){$ka=(array)$b["ADD"];foreach($ue
as$x=>$X){if(!is_string($x))$ka[]="\n$X";}if(!queries("CREATE TABLE ".table($B)." (".implode(",",$ka)."\n)"))return
false;}else{if($S!=$B)queries("EXEC sp_rename ".q(table($S)).", ".q($B));if($ue)$b[""]=$ue;foreach($b
as$x=>$X){if(!queries("ALTER TABLE ".table($B)." $x".implode(",",$X)))return
false;}}$qk="@name = N'MS_Description', @level0type = N'Schema', @level0name = ".q(get_schema()).", @level1type = N'Table', @level1name = ".q($B);foreach($Ob
as$x=>$X){list($ed,$Mb)=$X;$rk="$qk, @level2type = N'Column', @level2name = ".q($x);if($ed)queries("EXEC sp_dropextendedproperty $rk");if($Mb!="")queries("EXEC sp_addextendedproperty $rk, @value = $Mb");}if($f!==null){if(idx(table_status1($B),"Comment")!="")queries("EXEC sp_dropextendedproperty $qk");if($f!="")queries("EXEC sp_addextendedproperty $qk, @value = ".q($f));}return
true;}function
alter_indexes($S,$b){$v=[];$ed=[];$uk=[];foreach($b
as$X){if($X[2]=="DROP"){if($X[0]=="PRIMARY"||($X[0]=="UNIQUE"&&get_val("SELECT is_unique_constraint FROM sys.indexes WHERE object_id = OBJECT_ID(".q(table($S)).") AND name = ".q($X[1]))))$ed[]=idf_escape($X[1]);else$v[]=idf_escape($X[1])." ON ".table($S);}else$uk[]=($X[0]!="PRIMARY"?"CREATE $X[0] ".($X[0]!="INDEX"?"INDEX ":"").idf_escape($X[1]!=""?$X[1]:uniqid($S."_"))." ON ".table($S):"ALTER TABLE ".table($S)." ADD PRIMARY KEY")." (".implode(", ",$X[2]).")";}if($ed)array_unshift($uk,"ALTER TABLE ".table($S)." DROP ".implode(", ",$ed));if($v)array_unshift($uk,"DROP INDEX ".implode(", ",$v));foreach($uk
as$G){if(!queries($G))return
false;}return
true;}function
found_rows(array$T,array$Z){}function
foreign_keys($S){$I=[];$Ki=["CASCADE","NO ACTION","SET NULL","SET DEFAULT"];$L=get_schema();foreach(get_rows("EXEC sp_fkeys @fktable_name = ".q($S).", @fktable_owner = ".q($L))as$J){$q=&$I[$J["FK_NAME"]];$q["db"]=($J["PKTABLE_QUALIFIER"]==DB?"":$J["PKTABLE_QUALIFIER"]);$q["ns"]=($J["PKTABLE_OWNER"]==$L?"":$J["PKTABLE_OWNER"]);$q["table"]=$J["PKTABLE_NAME"];$q["on_update"]=$Ki[$J["UPDATE_RULE"]];$q["on_delete"]=$Ki[$J["DELETE_RULE"]];$q["source"][]=$J["FKCOLUMN_NAME"];$q["target"][]=$J["PKCOLUMN_NAME"];}return$I;}function
truncate_tables(array$U){return
apply_queries("TRUNCATE TABLE",$U);}function
drop_views(array$Fo){return
queries("DROP VIEW ".implode(", ",array_map('Adminer\table',$Fo)));}function
drop_tables(array$U){return
queries("DROP TABLE ".implode(", ",array_map('Adminer\table',$U)));}function
move_tables(array$U,array$Fo,$fn){return
apply_queries("ALTER SCHEMA ".idf_escape($fn)." TRANSFER",array_merge($U,$Fo));}function
trigger($B,$S){if($B=="")return[];$K=get_rows("SELECT s.name [Trigger],
CASE WHEN OBJECTPROPERTY(s.id, 'ExecIsInsertTrigger') = 1 THEN 'INSERT'
	WHEN OBJECTPROPERTY(s.id, 'ExecIsUpdateTrigger') = 1 THEN 'UPDATE'
	WHEN OBJECTPROPERTY(s.id, 'ExecIsDeleteTrigger') = 1 THEN 'DELETE' END [Event],
CASE WHEN OBJECTPROPERTY(s.id, 'ExecIsInsteadOfTrigger') = 1 THEN 'INSTEAD OF' ELSE 'AFTER' END [Timing],
c.text
FROM sysobjects s
JOIN syscomments c ON s.id = c.id
WHERE s.xtype = 'TR' AND s.name = ".q($B));$I=reset($K);if($I)$I["Statement"]=preg_replace('~^.+\s+AS\s+~isU','',$I["text"]);return($I?:[]);}function
triggers($S){$I=[];foreach(get_rows("SELECT sys1.name,
CASE WHEN OBJECTPROPERTY(sys1.id, 'ExecIsInsertTrigger') = 1 THEN 'INSERT'
	WHEN OBJECTPROPERTY(sys1.id, 'ExecIsUpdateTrigger') = 1 THEN 'UPDATE'
	WHEN OBJECTPROPERTY(sys1.id, 'ExecIsDeleteTrigger') = 1 THEN 'DELETE' END [Event],
CASE WHEN OBJECTPROPERTY(sys1.id, 'ExecIsInsteadOfTrigger') = 1 THEN 'INSTEAD OF' ELSE 'AFTER' END [Timing]
FROM sysobjects sys1
JOIN sysobjects sys2 ON sys1.parent_obj = sys2.id
WHERE sys1.xtype = 'TR' AND sys2.name = ".q($S))as$J)$I[$J["name"]]=[$J["Timing"],$J["Event"]];return$I;}function
trigger_options(){return["Timing"=>["AFTER","INSTEAD OF"],"Event"=>["INSERT","UPDATE","DELETE"],"Type"=>["AS"],];}function
routine($B,$V){$Gc=get_val("SELECT m.definition
FROM sys.objects o
JOIN sys.sql_modules m ON m.object_id = o.object_id
WHERE o.schema_id = SCHEMA_ID(".q(get_schema()).") AND o.name = ".q($B)." AND o.type = ".q($V=="PROCEDURE"?"P":"FN"));if(!$Gc)return[];preg_match('~^((?:[^[]|\[[^]]*])*\s+AS\s+)(?=\S)(.*)\z~isU',$Gc,$A);$gf=$A[1];$I=["definition"=>$A[2],"fields"=>[]];foreach(get_rows("SELECT p.name, TYPE_NAME(p.user_type_id) [type], p.max_length, p.precision, p.scale, p.is_output
FROM sys.parameters p
JOIN sys.objects o ON p.object_id = o.object_id
WHERE o.schema_id = SCHEMA_ID(".q(get_schema()).") AND o.name = ".q($B)."
ORDER BY p.parameter_id")as$J){$ee=$J["type"];$y=type_length($ee,$J);$n=["field"=>preg_replace('~^@~','',$J["name"]),"type"=>$ee,"length"=>$y,"full_type"=>$ee.($y!=""?"($y)":""),"null"=>true,"inout"=>($J["is_output"]?"OUTPUT":""),"default"=>($J["name"]!=""&&preg_match('~'.preg_quote($J["name"],"~").'\s(?:[^=,(\'@]|\([^)]*\))*=\s*(N?\'(?:[^\']|\'\')*+\'|[-+]?[\w.]+)~i',$gf,$A)?$A[1]:null),];if($n["field"]=="")$I["returns"]=$n;else$I["fields"][]=$n;}return$I;}function
routines(){return
get_rows("SELECT o.name SPECIFIC_NAME, o.name ROUTINE_NAME,
	CASE o.type WHEN 'P' THEN 'PROCEDURE' ELSE 'FUNCTION' END ROUTINE_TYPE, TYPE_NAME(p.user_type_id) DTD_IDENTIFIER
FROM sys.objects o
LEFT JOIN sys.parameters p ON o.object_id = p.object_id AND p.parameter_id = 0
WHERE o.schema_id = SCHEMA_ID(".q(get_schema()).") AND o.type IN ('P', 'FN')
ORDER BY o.name");}function
routine_languages(){return[];}function
routine_options($el){return[];}function
routine_id($B,array$J){return
table($B);}function
schemas(){return
get_vals("SELECT name FROM sys.schemas");}function
get_schema(){if($_GET["ns"]!="")return$_GET["ns"];return
get_val("SELECT SCHEMA_NAME()");}function
set_schema($L,$h=null){$_GET["ns"]=$L;return!!get_val("SELECT 1 FROM sys.schemas WHERE name = ".q($L),0,$h);}function
schema_comment($L){return(string)get_val("SELECT CAST(value AS nvarchar(max)) FROM fn_listextendedproperty('MS_Description', 'SCHEMA', ".q($L).", NULL, NULL, NULL, NULL)");}function
set_schema_comment($L,$f){$qk="@name = N'MS_Description', @level0type = N'Schema', @level0name = ".q($L);return(schema_comment($L)==""||queries("EXEC sp_dropextendedproperty $qk"))&&($f==""||queries("EXEC sp_addextendedproperty $qk, @value = ".q($f)));}function
create_sql($S,$La,$Dm){$Q=table_status1($S);if(is_view($Q)){$Eo=view($S);return"CREATE VIEW ".table($S)." AS $Eo[select]";}$qk="EXEC sp_addextendedproperty @name = N'MS_Description', @level0type = N'Schema', @level0name = ".q(get_schema()).", @level1type = N'Table', @level1name = ".q($S);$Ob=($Q["Comment"]!=""?";\n\n$qk, @value = ".q($Q["Comment"]):"");$o=[];$hk=false;foreach(fields($S)as$B=>$n){$X=process_field($n,$n);if($X[6])$hk=true;unset($X[5]);if($n["generated"])unset($X[1],$X[2]);$o[]=implode("",$X);if($n["comment"]!="")$Ob
.=";\n\n$qk, @level2type = N'Column', @level2name = ".q($B).", @value = ".q($n["comment"]);}foreach(indexes($S)as$B=>$v){if(!$hk||$v["type"]!="PRIMARY"){$e=[];foreach($v["columns"]as$x=>$X)$e[]=idf_escape($X).($v["descs"][$x]?" DESC":"");$B=idf_escape($B);$o[]=($v["type"]=="INDEX"?"INDEX $B":"CONSTRAINT $B ".($v["type"]=="UNIQUE"?"UNIQUE":"PRIMARY KEY"))." (".implode(", ",$e).")";}}foreach(driver()->checkConstraints($S)as$B=>$rb)$o[]="CONSTRAINT ".idf_escape($B)." CHECK ($rb)";return"CREATE TABLE ".table($S)." (\n\t".implode(",\n\t",$o)."\n)$Ob";}function
foreign_keys_sql($S){$o=[];foreach(foreign_keys($S)as$ue)$o[]=ltrim(format_foreign_key($ue));return($o?"ALTER TABLE ".table($S)." ADD\n\t".implode(",\n\t",$o).";\n\n":"");}function
truncate_sql($S){return"TRUNCATE TABLE ".table($S);}function
use_sql($wc,$Dm=""){return"USE ".idf_escape($wc);}function
use_schema_sql($L,$Dm){$B=idf_escape($L);$i="EXEC(".q("CREATE SCHEMA $B").")";$f=schema_comment($L);if($f!="")$i="BEGIN\n$i\nEXEC sp_addextendedproperty @name = N'MS_Description', @level0type = N'Schema', @level0name = ".q($L).", @value = ".q($f)."\nEND";return($Dm=="DROP+CREATE"?"DROP SCHEMA IF EXISTS $B;\n":"")."IF SCHEMA_ID(".q($L).") IS NULL $i";}function
trigger_sql($S){$I="";foreach(triggers($S)as$B=>$In)$I
.=create_trigger(" ON ".table($S),trigger($B,$S)).";";return$I;}function
convert_field(array$n){if($n["type"]=="timestamp")return"CONVERT(varchar(18), CONVERT(binary(8), ".idf_escape($n["field"])."), 1)";}function
unconvert_field(array$n,$I){return($n["type"]=="timestamp"?"CONVERT(binary(8), $I, 1)":$I);}function
support($Zd){return
preg_match('~^(check|comment|columns|database|drop_col|dump|fast_status|indexes|descidx|procedure|routine|routine_default|scheme|sql|table|transaction_ddl|trigger|view|view_trigger)$~',$Zd);}}add_driver("oracle","Oracle");if(isset($_GET["oracle"])){define('Adminer\DRIVER',"oracle");function
easy_connect(array$N){return
url_host($N["host"]).($N["port"]!=""?":$N[port]":"").$N["path"];}if(extension_loaded("oci8")&&$_GET["ext"]!="pdo"){class
Db
extends
SqlDb{var$extension="OCI8";var$error_offset=0;var$timeout=0;private$link,$transaction=false;private$query_timeout=0;function
attach(array$N,$W,#[\SensitiveParameter]
$E){$this->link=@oci_new_connect($W,$E,easy_connect($N),"AL32UTF8");if($this->link){$this->server_info=oci_server_version($this->link);return'';}$m=oci_error();return($m?$m["message"]:'Unknown error.');}function
quote($R){return"'".str_replace("'","''",$R)."'";}function
select_db($wc){return$this->query("ALTER SESSION SET CURRENT_SCHEMA = ".idf_escape($wc));}function
query($G,$Un=false){$H=oci_parse($this->link,$G);$this->error="";$this->error_offset=0;if(!$H){$m=oci_error($this->link);$this->errno=$m["code"];$this->error=$m["message"];return
false;}$qn=$this->timeout;$xk=$this->query_timeout;if($qn){$this->timeout=0;$this->timeout(1000*$qn);}$Ed=[];$I=adminer()->executeQuery($G,function()use($H,&$Ed){$Ed=php_errors(function()use($H,&$I){$I=oci_execute($H,($this->transaction?OCI_NO_AUTO_COMMIT:OCI_COMMIT_ON_SUCCESS));});return$I;});if($qn)$this->timeout($xk);if($Ed)$this->error=end($Ed);if(!$I){$m=oci_error($H);$this->error_offset=($m?$m["offset"]:0);}if($I){if(oci_num_fields($H))return
new
Result($H);$this->affected_rows=oci_num_rows($H);oci_free_statement($H);}return$I;}function
timeout($Lh){$this->query_timeout=$Lh;return
function_exists('oci_set_call_timeout')&&oci_set_call_timeout($this->link,$Lh);}function
inTransaction(){return$this->transaction;}function
begin(){$this->transaction=true;return
true;}function
commit(){return$this->end_transaction($this->transaction_command("COMMIT",'oci_commit'));}function
rollback(){return$this->end_transaction($this->transaction_command("ROLLBACK",'oci_rollback'));}private
function
transaction_command($G,$r){return
adminer()->executeQuery($G,function()use($r){return@$r($this->link);});}private
function
end_transaction($I){$this->transaction=false;if(!$I){$m=oci_error($this->link);$this->errno=$m["code"];$this->error=$m["message"];}return$I;}}class
Result{var$num_rows;private$result,$offset=1;function
__construct($H){$this->result=$H;}private
function
convert($J){foreach((array)$J
as$x=>$X){if(is_a($X,'OCILob')||is_a($X,'OCI-Lob'))$J[$x]=$X->load();}return$J;}function
fetch_assoc(){return$this->convert(oci_fetch_assoc($this->result));}function
fetch_row(){return$this->convert(oci_fetch_row($this->result));}function
fetch_field(){$d=$this->offset++;$I=new
\stdClass;$I->name=oci_field_name($this->result,$d);$V=oci_field_type($this->result,$d);$I->native_type=idx([100=>"binary_float","binary_double"],$V,$V);return$I;}}}elseif(extension_loaded("pdo_oci")){class
Db
extends
PdoDb{var$extension="PDO_OCI";var$timeout=0;private$query_timeout=0;function
attach(array$N,$W,#[\SensitiveParameter]
$E){return$this->dsn("oci:dbname=//".easy_connect($N).";charset=AL32UTF8",$W,$E);}function
select_db($wc){return$this->query("ALTER SESSION SET CURRENT_SCHEMA = ".idf_escape($wc));}function
query($G,$Un=false){$qn=$this->timeout;if(!$qn)return
parent::query($G,$Un);$xk=$this->query_timeout;$this->timeout=0;$this->timeout(1000*$qn);$I=parent::query($G,$Un);$this->timeout($xk);return$I;}function
timeout($Lh){$this->query_timeout=$Lh;return$this->pdo->setAttribute(1004,$Lh);}}}class
Driver
extends
SqlDriver{static$extensions=["OCI8","PDO_OCI"];static$jush="oracle";static$serverPath=true;var$insertFunctions=["date"=>"current_date","timestamp"=>"current_timestamp",];var$editFunctions=["number|float|double"=>"+/-","date|timestamp"=>"+ interval/- interval","char|clob"=>"||",];var$functions=["length","lower","round","upper"];var$grouping=["avg","count","count distinct","max","min","sum"];function
operators($Nm){return["=","<",">","<=",">=","!=","LIKE","LIKE %%","IN","BETWEEN","IS NULL","NOT LIKE","NOT IN","IS NOT NULL","SQL"];}static
function
connect($N,$W,#[\SensitiveParameter]
$E){$g=parent::connect($N,$W,$E);if(is_object($g))$g->query("ALTER SESSION SET CURSOR_SHARING = FORCE"." NLS_DATE_FORMAT = 'YYYY-MM-DD HH24:MI:SS'"." NLS_TIMESTAMP_FORMAT = 'YYYY-MM-DD HH24:MI:SS.FF'"." NLS_TIMESTAMP_TZ_FORMAT = 'YYYY-MM-DD HH24:MI:SS.FF TZH:TZM'");return$g;}function
__construct(Db$g){parent::__construct($g);$this->types=['Numbers'=>["number"=>38,"binary_float"=>12,"binary_double"=>21],'Date and time'=>["date"=>19,"timestamp"=>29,"interval year"=>12,"interval day"=>28],'Strings'=>["char"=>2000,"varchar2"=>4000,"nchar"=>2000,"nvarchar2"=>4000,"clob"=>4294967295,"nclob"=>4294967295],'Binary'=>["raw"=>2000,"long raw"=>2147483648,"blob"=>4294967295,"bfile"=>4294967296],'Geometry'=>["sdo_geometry"=>0],];}function
begin(){return$this->conn->begin();}function
slowQuery($G,$qn){$this->conn->timeout=$qn;return$G;}function
convertSearch($u,array$X,array$n){$V=$n["type"];$Lj=strpos($X["op"],"LIKE")!==false;if($V=="xmltype")return"XMLSERIALIZE(CONTENT $u AS VARCHAR2(4000))";if($V=="json")return"JSON_SERIALIZE($u)";if(preg_match('~^(date|timestamp)~',$V))return"TO_CHAR($u, 'YYYY-MM-DD HH24:MI:SS')";if(preg_match('~char~',$V)||(preg_match('~clob~',$V)&&$Lj))return$u;return(!$Lj&&preg_match(number_type(),$V)?$u:"TO_CHAR($u)");}function
quoteBinary($nl){return"HEXTORAW(".q(bin2hex($nl)).")";}function
typeName(\stdClass$n){return
strtolower(parent::typeName($n));}function
errorLine($G){$_i=(isset($this->conn->error_offset)?$this->conn->error_offset:0);return($_i?substr_count($G,"\n",0,min($_i,strlen($G)))+1:0);}function
tableHelp($B,$jg=false){if(DB=="SYS"){if(preg_match('~^G?V_\$(.+)~',$B,$A))return"refrn/V-$A[1].html";if(preg_match('~^(ALL|DBA|USER)_~',$B))return"refrn/$B.html";}}function
select($S,array$M,array$Z,array$Oe,array$C=[],$z=1,$D=0,$jk=false){if(in_array("*",$M)){$ec=[];$ye=false;foreach(fields($S)as$B=>$n){$Fa=convert_field($n);$ye=($ye||$Fa);$ec[]=($Fa?"$Fa AS ":"").idf_escape($B);}if($ye)$M=$ec;}return
parent::select($S,$M,$Z,$Oe,$C,$z,$D,$jk);}function
allFields(){$I=[];$K=get_rows('SELECT c.table_name "tab", c.column_name "field", c.data_type "type", c.nullable "nullable",
	c.data_precision "precision", c.data_scale "scale", c.char_col_decl_length "char_length"
FROM all_tab_columns c
WHERE '.where_owner("c.owner").'
ORDER BY c.table_name, c.column_id',$this->conn);foreach($K
as$J){$y=($J["precision"]==""&&$J["scale"]!=""?"*":$J["precision"]).",$J[scale]";$J["length"]=(strpos($J["type"],"(")?"":($y==","?$J["char_length"]:$y));$J["type"]=strtolower($J["type"]);$J["null"]=($J["nullable"]=="Y");$I[$J["tab"]][]=$J;}return$I;}}function
idf_escape($u){return'"'.str_replace('"','""',$u).'"';}function
table($u){return
idf_escape($u);}function
get_databases($se){$I=get_vals("SELECT username FROM all_users WHERE oracle_maintained = 'N' ORDER BY 1");return($I?:get_vals("SELECT username FROM all_users ORDER BY 1"));}function
limit($G,$Z,$z,$_i=0,$Gl=" "){return($_i?" * FROM (SELECT t.*, rownum AS rnum FROM (SELECT $G$Z) t WHERE rownum <= ".($z+$_i).") WHERE rnum > $_i":($z?" * FROM (SELECT $G$Z) WHERE rownum <= ".($z+$_i):" $G$Z"));}function
limit1($S,$G,$Z,$Gl="\n"){return" $G$Z";}function
db_collation($k,array$Hb){static$I;if($I===null)$I=get_val("SELECT value FROM nls_database_parameters WHERE parameter = 'NLS_CHARACTERSET'");return$I;}function
logged_user(){return
get_val("SELECT USER FROM DUAL");}function
where_owner($oj="owner"){return"$oj = ".q(DB);}function
views_table($e){return"(SELECT $e FROM all_views WHERE ".where_owner().")";}function
objects_table(){return"(SELECT object_name, DECODE(object_type, 'VIEW', 'view', 'table') object_type FROM all_objects WHERE ".where_owner()." AND object_type IN ('TABLE', 'VIEW'))";}function
tables_list(){return
get_key_vals("SELECT * FROM ".objects_table()." ORDER BY 1");}function
count_tables(array$j){$I=[];foreach($j
as$k)$I[$k]=get_val("SELECT COUNT(*) FROM all_objects WHERE object_type IN ('TABLE', 'VIEW') AND owner = ".q($k));return$I;}function
table_status($B="",$Yd=false){$I=[];$tl=q($B);if($Yd||$B!=""){foreach(get_rows('SELECT object_name "Name", object_type "Engine" FROM '.objects_table().($B!=""?" WHERE object_name = $tl":"").' ORDER BY 1')as$J)$I[$J["Name"]]=$J;return$I;}foreach(get_rows('SELECT t.table_name "Name", \'table\' "Engine", s.bytes "Data_length", i.bytes "Index_length", t.num_rows "Rows"
FROM all_tables t
LEFT JOIN (SELECT segment_name, SUM(bytes) bytes FROM user_segments WHERE segment_type LIKE \'TABLE%\' GROUP BY segment_name) s ON s.segment_name = t.table_name
LEFT JOIN (SELECT i.table_name, SUM(s.bytes) bytes FROM user_indexes i
	JOIN user_segments s ON s.segment_name = i.index_name AND s.segment_type LIKE \'INDEX%\' GROUP BY i.table_name) i ON i.table_name = t.table_name
WHERE '.where_owner("t.owner")."
UNION SELECT view_name, 'view', 0, 0, 0 FROM ".views_table("view_name")."
ORDER BY 1")as$J)$I[$J["Name"]]=$J;foreach(get_vals("SELECT table_name FROM all_indexes ai WHERE ".where_owner("table_owner")." AND (status = 'UNUSABLE'
	OR EXISTS (SELECT 1 FROM all_ind_partitions aip WHERE aip.index_owner = ai.owner AND aip.index_name = ai.index_name AND aip.status = 'UNUSABLE')
	OR EXISTS (SELECT 1 FROM all_ind_subpartitions ais WHERE ais.index_owner = ai.owner AND ais.index_name = ai.index_name AND ais.status = 'UNUSABLE'))")as$S){if($I[$S])$I[$S]["invalid_index"]="1";}return$I;}function
is_view(array$T){return$T["Engine"]=="view";}function
fk_support(array$T){return
true;}function
fields($S){$I=[];$xf=null;$hk=[];foreach(table_constraints($S)as$Xb){if($Xb["type"]=="P")$hk=$Xb["columns"];}foreach(get_rows("SELECT * FROM all_tab_columns WHERE table_name = ".q($S)." AND ".where_owner()." ORDER BY column_id")as$J){$V=$J["DATA_TYPE"];$y=($J["DATA_PRECISION"]==""&&$J["DATA_SCALE"]!=""?"*":$J["DATA_PRECISION"]).",$J[DATA_SCALE]";if($y==","){$y=($V=="RAW"?$J["DATA_LENGTH"]:(preg_match('~CHAR~',$V)?$J["CHAR_COL_DECL_LENGTH"]:""));if($J["CHAR_USED"]=="C"&&preg_match('~^(VARCHAR2|CHAR)$~',$V))$y="$J[CHAR_LENGTH] CHAR";}elseif(strpos($V,"("))$y="";$l=$J["DATA_DEFAULT"];$Dc=false;if($l!==null){$l=rtrim($l);if(preg_match("~^'(?:[^']|'')*'\$~s",$l))$l=idf_unescape($l);elseif(preg_match('~^NULL$~i',$l))$l=null;else$Dc=!is_numeric($l);}if($J["IDENTITY_COLUMN"]=="YES"){if($xf===null)$xf=get_key_vals("SELECT column_name, generation_type FROM all_tab_identity_cols WHERE table_name = ".q($S)." AND ".where_owner());$l="GENERATED ".$xf[$J["COLUMN_NAME"]].($J["DEFAULT_ON_NULL"]=="YES"?" ON NULL":"")." AS IDENTITY";}$mk=["insert"=>1,"select"=>1,"update"=>1,"order"=>1];if($J["DATA_TYPE_OWNER"]==""||$V=="XMLTYPE")$mk["where"]=1;$I[$J["COLUMN_NAME"]]=["field"=>$J["COLUMN_NAME"],"full_type"=>$V.($y?"($y)":""),"type"=>strtolower($V),"length"=>$y,"default"=>$l,"default_sql"=>($Dc&&$J["IDENTITY_COLUMN"]!="YES"),"null"=>($J["NULLABLE"]=="Y"),"auto_increment"=>($J["IDENTITY_COLUMN"]=="YES"),"privileges"=>$mk,"primary"=>in_array($J["COLUMN_NAME"],$hk),];}return$I;}function
table_constraints($S,$h=null){static$gb=[];if(!$h&&isset($gb[$S]))return$gb[$S];$I=[];foreach(get_rows('SELECT c.constraint_name "name", c.constraint_type "type", c.r_owner "r_owner", c.r_constraint_name "r_constraint", c.delete_rule "delete_rule", cc.column_name "column"
FROM all_constraints c
JOIN all_cons_columns cc ON cc.owner = c.owner AND cc.constraint_name = c.constraint_name
WHERE c.constraint_type IN (\'P\', \'U\', \'R\') AND '.where_owner("c.owner")." AND c.table_name = ".q($S).'
ORDER BY cc.position',$h)as$J){$B=$J["name"];$I[$B]["type"]=$J["type"];$I[$B]["r_owner"]=$J["r_owner"];$I[$B]["r_constraint"]=$J["r_constraint"];$I[$B]["delete_rule"]=$J["delete_rule"];$I[$B]["columns"][]=$J["column"];}if(!$h)$gb[$S]=$I;return$I;}function
indexes($S,$h=null){$I=[];$Yb=[];$Bj=[];foreach(table_constraints($S,$h)as$B=>$Xb)$Yb[$B]=$Xb["type"];foreach(get_rows("SELECT aic.*, atc.data_default, ai.status, ai.partitioned
FROM all_ind_columns aic
JOIN all_indexes ai ON ai.owner = aic.index_owner AND ai.index_name = aic.index_name
LEFT JOIN all_tab_cols atc ON aic.column_name = atc.column_name AND aic.table_name = atc.table_name AND aic.index_owner = atc.owner
WHERE aic.table_name = ".q($S)." AND ".where_owner("aic.table_owner")."
ORDER BY aic.column_position",$h)as$J){$Jf=$J["INDEX_NAME"];$Kb=$J["DATA_DEFAULT"];$Kb=($Kb?trim($Kb,'"'):$J["COLUMN_NAME"]);$V=idx($Yb,$Jf);$I[$Jf]["type"]=($V=="P"?"PRIMARY":($V=="U"?"UNIQUE":"INDEX"));$I[$Jf]["invalid"]=($J["STATUS"]=="UNUSABLE");$I[$Jf]["columns"][]=$Kb;$I[$Jf]["lengths"][]=($J["CHAR_LENGTH"]&&$J["CHAR_LENGTH"]!=$J["COLUMN_LENGTH"]?$J["CHAR_LENGTH"]:null);$I[$Jf]["descs"][]=($J["DESCEND"]&&$J["DESCEND"]=="DESC"?'1':null);if($J["PARTITIONED"]=="YES")$Bj[$Jf]=q($Jf);}if($Bj){$Cf=where_owner("index_owner")." AND index_name IN (".implode(", ",$Bj).") AND status = 'UNUSABLE'";foreach(get_rows("SELECT index_name FROM all_ind_partitions WHERE $Cf UNION SELECT index_name FROM all_ind_subpartitions WHERE $Cf",$h)as$J)$I[$J["INDEX_NAME"]]["invalid"]=true;}uasort($I,function($ha,$Pa){$C=["PRIMARY"=>0,"UNIQUE"=>1,"INDEX"=>2];return$C[$ha["type"]]-$C[$Pa["type"]];});return$I;}function
view($B){$K=get_rows('SELECT text "select" FROM '.views_table("view_name, text").' WHERE view_name = '.q($B));return($K?$K[0]:[]);}function
collations(){return[];}function
information_schema($k,$L=""){return
in_array($L!=""?$L:$k,["INFORMATION_SCHEMA","SYS","SYSTEM"]);}function
error(){return
h(connection()->error);}function
explain(Db$g,$G){$g->query("EXPLAIN PLAN FOR $G");return$g->query("SELECT * FROM plan_table");}function
found_rows(array$T,array$Z){}function
auto_increment(){return"";}function
alter_table($S,$B,array$o,array$ue,$f,$xd,$Gb,$La,$Cj){$b=$ed=[];$fj=($S?fields($S):[]);foreach($o
as$n){$X=$n[1];if($X&&$n[0]!=""&&idf_escape($n[0])!=$X[0])queries("ALTER TABLE ".table($S)." RENAME COLUMN ".idf_escape($n[0])." TO $X[0]");$ej=$fj[$n[0]];if($X&&$ej){$Bi=process_field($ej,$ej);if(array_slice($X,1)==array_slice($Bi,1))continue;if($X[2]==$Bi[2])$X[2]="";}if($X){list($X[2],$X[3])=[$X[3],$X[2]];$b[]=($S!=""?($n[0]!=""?"MODIFY (":"ADD ("):"  ").implode($X).($S!=""?")":"");}else$ed[]=idf_escape($n[0]);}$b=array_merge($b,$ue);if($S=="")return
queries("CREATE TABLE ".table($B)." (\n".implode(",\n",$b)."\n)");return(!$b||queries("ALTER TABLE ".table($S)."\n".implode("\n",$b)))&&(!$ed||queries("ALTER TABLE ".table($S)." DROP (".implode(", ",$ed).")"))&&($S==$B||queries("ALTER TABLE ".table($S)." RENAME TO ".table($B)));}function
alter_indexes($S,$b){$ed=[];$uk=[];foreach($b
as$X){if($X[0]!="INDEX"){$X[2]=preg_replace('~ DESC$~','',$X[2]);$i=($X[2]=="DROP"?"\nDROP CONSTRAINT ".idf_escape($X[1]):"\nADD".($X[1]!=""?" CONSTRAINT ".idf_escape($X[1]):"")." $X[0] ".($X[0]=="PRIMARY"?"KEY ":"")."(".implode(", ",$X[2]).")");array_unshift($uk,"ALTER TABLE ".table($S).$i);}elseif($X[2]=="DROP")$ed[]=idf_escape($X[1]);else$uk[]="CREATE INDEX ".idf_escape($X[1]!=""?$X[1]:uniqid($S."_"))." ON ".table($S)." (".implode(", ",$X[2]).")";}if($ed)array_unshift($uk,"DROP INDEX ".implode(", ",$ed));foreach($uk
as$G){if(!queries($G))return
false;}return
true;}function
foreign_keys($S){$I=[];$in=[];foreach(table_constraints($S)as$B=>$Xb){if($Xb["type"]=="R"){$I[$B]=["source"=>$Xb["columns"],"target"=>[],"on_delete"=>$Xb["delete_rule"],"on_update"=>null,];$in[$B]=[$Xb["r_owner"],$Xb["r_constraint"]];}}if($in){$Z=[];foreach($in
as$fn)$Z[]="(owner = ".q($fn[0])." AND constraint_name = ".q($fn[1]).")";foreach(get_rows("SELECT owner, constraint_name, table_name, column_name FROM all_cons_columns WHERE ".implode(" OR ",array_unique($Z))." ORDER BY position")as$J){foreach($in
as$B=>$fn){if($fn==[$J["OWNER"],$J["CONSTRAINT_NAME"]]){$I[$B]["db"]=($J["OWNER"]==DB?"":$J["OWNER"]);$I[$B]["table"]=$J["TABLE_NAME"];$I[$B]["target"][]=$J["COLUMN_NAME"];}}}}return$I;}function
trigger($B,$S){if($B=="")return[];$K=get_rows('SELECT trigger_name "Trigger", trigger_type "Type", triggering_event "Event", trigger_body "Statement"
FROM all_triggers
WHERE trigger_name = '.q($B)." AND ".where_owner());$I=reset($K);if($I){$V=$I["Type"];$I["Timing"]=(preg_match('~^(BEFORE|AFTER|INSTEAD OF)~',$V,$A)?$A[1]:$V);$I["Type"]=(preg_match('~EACH ROW~',$V)||$V=="INSTEAD OF"?"FOR EACH ROW":"");}return($I?:[]);}function
triggers($S){$I=[];foreach(get_rows("SELECT trigger_name, trigger_type, triggering_event FROM all_triggers WHERE table_name = ".q($S)." AND ".where_owner())as$J)$I[$J["TRIGGER_NAME"]]=[preg_replace('~ (STATEMENT|EACH ROW)$~','',$J["TRIGGER_TYPE"]),$J["TRIGGERING_EVENT"]];return$I;}function
trigger_options(){return["Timing"=>["BEFORE","AFTER","INSTEAD OF"],"Event"=>["INSERT","UPDATE","DELETE","INSERT OR UPDATE","INSERT OR DELETE","UPDATE OR DELETE","INSERT OR UPDATE OR DELETE"],"Type"=>["FOR EACH ROW",""],];}function
truncate_tables(array$U){return
apply_queries("TRUNCATE TABLE",$U);}function
drop_views(array$Fo){return
apply_queries("DROP VIEW",$Fo);}function
drop_tables(array$U){return
apply_queries("DROP TABLE",$U);}function
last_id($H){return"0";}function
create_database($k,$Gb){$I=queries("CREATE USER ".idf_escape($k)." NO AUTHENTICATION");return($I?queries("GRANT UNLIMITED TABLESPACE TO ".idf_escape($k)):$I);}function
drop_databases(array$j){$I=true;foreach($j
as$k)$I=!!queries("DROP USER ".idf_escape($k)." CASCADE")&&$I;return$I;}function
rename_database($B,$Gb){return!!queries("ALTER USER ".idf_escape(DB)." RENAME TO ".idf_escape($B));}function
show_variables(){return
get_rows('SELECT name, display_value FROM v$parameter');}function
show_status(){$I=[];$K=get_rows('SELECT * FROM v$instance');foreach(reset($K)as$x=>$X)$I[]=[$x,$X];return$I;}function
process_list(){return
get_rows('SELECT
	sess.process AS "process",
	sess.username AS "user",
	sess.schemaname AS "schema",
	sess.status AS "status",
	sess.wait_class AS "wait_class",
	sess.seconds_in_wait AS "seconds_in_wait",
	sql.sql_text AS "sql_text",
	sess.machine AS "machine",
	sess.port AS "port"
FROM v$session sess
LEFT JOIN v$sql sql ON sql.sql_id = sess.sql_id
WHERE sess.type = \'USER\'
ORDER BY PROCESS
');}function
convert_field(array$n){if($n["type"]=="sdo_geometry")return"SDO_UTIL.TO_WKTGEOMETRY(".idf_escape($n["field"]).")";}function
unconvert_field(array$n,$I){return($n["type"]=="sdo_geometry"?"SDO_UTIL.FROM_WKTGEOMETRY($I)":$I);}function
support($Zd){return
preg_match('~^(columns|database|drop_col|fast_status|indexes|descidx|processlist|sql|status|table|trigger|variables|view|view_trigger)$~',$Zd);}}class
Adminer{static$instance;var$error='';function
name(){return"<a href='https://www.adminer.org/'".target_blank()." id='h1'><img src='".h(preg_replace("~\\?.*~","",ME)."?file=logo.svg&version=6.3.5+86b3a5ff")."' width='24' height='24' alt='' id='logo'>Adminer</a>";}function
credentials(){return[SERVER,$_GET["username"],get_password()];}function
connectSsl(){}function
permanentLogin($i=false){return
password_file($i);}function
bruteForceKey(){return$_SERVER["REMOTE_ADDR"];}function
verifyLoginToken(){return
true;}function
serverName($N){return
h($N);}function
database(){return
DB;}function
databases($se=true){return
get_databases($se);}function
pluginsLinks(){}function
operators($Nm=null){return
driver()->operators($Nm);}function
schemas(){$I=schemas();if($_GET["ns"]!=""&&!in_array($_GET["ns"],$I))array_unshift($I,$_GET["ns"]);return$I;}function
queryTimeout(){return
2;}function
afterConnect(){}function
headers(){}function
csp(array$nc){return$nc;}function
verifyVersion(){return
true;}function
donation(){return"<a href='https://www.adminer.org/donation/'".target_blank()." id='donation' title='".'Donate'."'>❤️</a>";}function
serviceWorker(){service_worker();}function
manifest(){$rf=$_SERVER["HTTP_HOST"]?:$_SERVER["SERVER_NAME"];$El=preg_replace('~\?.*~','',ME)?:'.';return['name'=>"Adminer".($rf!=""?" - $rf":""),'short_name'=>'Adminer','description'=>'Database management in a single PHP file','start_url'=>$El,'scope'=>$El,'display'=>'minimal-ui','icons'=>[['src'=>preg_replace("~\\?.*~","",ME)."?file=logo.svg&version=6.3.5+86b3a5ff",'sizes'=>'any','type'=>'image/svg+xml']],];}function
head($sc=null){return
true;}function
bodyClass(){echo" adminer";}function
css(){$I=[];foreach(["","-dark"]as$Gh){$p="adminer$Gh.css";if(file_exists($p)){$ge=file_get_contents($p);$I["$p?v=".crc32($ge)]=($Gh?"dark":(preg_match('~prefers-color-scheme:\s*dark~',$ge)?'':'light'));}}return$I;}function
loginForm(){echo"<table class='layout'>\n",adminer()->loginFormField('driver','<tr><th id="label-driver">'.'System'.'<td>',html_select("auth[driver]",SqlDriver::$drivers,DRIVER,on('change','loginDriver'),'label-driver')),adminer()->loginFormField('server','<tr><th id="label-server">'.'Server'.'<td>',"<input name='auth[server]' aria-labelledby='label-server' value='".h(SERVER)."' title='".'hostname[:port] or :socket'."' placeholder='localhost' autocapitalize='off'>"),adminer()->loginFormField('username','<tr><th id="label-username">'.'Username'.'<td>','<input name="auth[username]" id="username" aria-labelledby="label-username" autofocus value="'.h($_GET["username"]).'" autocomplete="username" autocapitalize="off">'.script("fire(qs('#username').form['auth[driver]'], 'change');")),adminer()->loginFormField('password','<tr><th id="label-password">'.'Password'.'<td>','<input type="password" name="auth[password]" aria-labelledby="label-password" autocomplete="current-password">'),adminer()->loginFormField('db','<tr><th id="label-db">'.'Database'.'<td>','<input name="auth[db]" aria-labelledby="label-db" value="'.h($_GET["db"]).'" autocapitalize="off">'),"</table>\n","<p><input type='submit' value='".'Login'."'>\n",checkbox("auth[permanent]",1,$_COOKIE["adminer_permanent"],'Permanent login')."\n";}function
loginFormField($B,$if,$Y){return$if.$Y."\n";}function
login($Wg,#[\SensitiveParameter]
$E){if($E=="")return'Adminer does not support accessing a database without a password.'.require_password_link(null);if(!Driver::$passwords)return'The database does not support passwords.'.require_password_link($E);if(!password_required())return'The server accepts any password, so filling it in protects nothing.'.require_password_link($E);return
true;}function
tableName(array$Nm){return
h($Nm["Name"]);}function
fieldName(array$n,$C=0){$V=$n["full_type"].($n["null"]?" NULL":"");$f=$n["comment"];return'<span title="'.h($V.($f!=""?($V?": ":"").$f:'')).'">'.h($n["field"]).'</span>';}function
commentValue($V,$f){if($f==""||$V=='SCHEMA'||$V=='TABLE'||$V=='COLUMN')return
h($f);$ak=function($nl,$kb='td'){return
preg_replace('~^~m','<tr>',preg_replace('~\|~',"<$kb>",preg_replace('~\|$~m',"",rtrim($nl))));};$S='(\+--[-+]+\+\n)';$J='(\| .* \|\n)';return"<pre>\n".preg_replace_callback("~^$S?$J$S?($J*)$S?~m",function($A)use($ak){return"<table>\n".($A[1]?"<thead>".$ak($A[2],'th')."<tbody>\n":$ak($A[2])).$ak($A[4])."\n</table>";},preg_replace('~(\n(    -|mysql)&gt; )(.+)~',"\\1<code class='jush-sql'>\\3</code>",preg_replace('~(.+)\n---+\n~',"<b>\\1</b>\n",h($f))))."</pre>\n";}function
commentInput($V,$c,$f){$Y=h($f);return(preg_match('~\n~',$Y)?"<textarea$c rows='2' cols='".($V=='TABLE'?20:30)."' style='vertical-align: bottom;'>\n$Y</textarea>":"<input$c value='$Y'>");}function
selectLinks(array$Nm,$O=""){$B=$Nm["Name"];echo'<p class="links">';$Rg=[];if($B!="")$Rg["select"]='Select data';if(support("table")||support("indexes"))$Rg["table"]='Show structure';if(support("table")){if(is_view($Nm)){if(support("view"))$Rg["view"]='Alter view';}elseif(function_exists('Adminer\alter_table')&&$B!="")$Rg["create"]='Alter table';}if($O!==null)$Rg["edit"]='New item';foreach($Rg
as$x=>$X)echo" <a href='".h(ME)."$x=".url_escape($B).($x=="edit"?$O:"")."'".bold(isset($_GET[$x])).">$X</a>";echo"\n";}function
foreignKeys($S){return
foreign_keys($S);}function
backwardKeys($S,$Mm){return[];}function
backwardKeysPrint(array$Ra,array$J){}function
selectQuery($G,$P,$Xd=false){$I="\n";if(!$Xd&&($Jo=driver()->warnings())){$t="warnings";$I=", <a href='#$t' class='toggle'>".'Warnings'."</a>"."$I<div id='$t' class='hidden'>\n$Jo</div>\n";}return"<p><code class='sql jush-".JUSH."'>".h(str_replace("\n"," ",$G))."</code> <span class='time'>(".format_time($P).")</span>".(support("sql")?" <a href='".h(ME)."sql=".url_escape($G)."' class='hover'>".'Edit'."</a>":"").$I;}function
sqlCommandQuery($G){return
shorten_utf8(trim($G),1000);}function
sqlPrintAfter(){}function
sqlUrlLength(){return
2000;}function
explain(Db$g,$G,array$bj){$H=explain($g,$G);if(!$H)return"";ob_start();print_select_result($H,$g,$bj);return
ob_get_clean();}function
rowDescription($S){return"";}function
rowDescriptions(array$K,array$ve){return$K;}function
selectLink($X,array$n){}function
selectVal($X,$_,array$n,$ij){$I=($X===null?"<i>NULL</i>":(preg_match("~char|binary|boolean~",$n["type"])&&!preg_match("~var~",$n["type"])?"<code>$X</code>":(preg_match('~^jsonb?$~',$n["full_type"])?"<code class='jush-json'>$X</code>":$X)));if(is_blob($n)&&!is_utf8($X))$I="<i>".lang_format(['%d byte','%d bytes'],strlen($ij))."</i>";return($_?"<a href='".h($_)."'".(is_url($_)?target_blank():"").">$I</a>":$I);}function
editVal($X,array$n){return$X;}function
config(){return[];}function
tableStructurePrint(array$o,$Nm=null){echo"<div class='scrollable'>\n","<table class='nowrap odds'>\n","<thead><tr><th>".'Column'."<th>".'Type'.(support("comment")?"<th>".'Comment':"")."<tbody>\n";$to=(support("type")?types():[]);foreach($o
as$n){echo"<tr><th>".h($n["field"]).doc_link([JUSH=>$n["doc"]]);$V=h($n["full_type"]);$Gb=h($n["collation"]);echo"<td><span title='$Gb'>".(in_array($V,$to)?"<a href='".h(ME.'type='.url_escape($V))."'>$V</a>":$V.($Gb&&isset($Nm["Collation"])&&$Gb!=$Nm["Collation"]?" $Gb":""))."</span>",($n["null"]?" <i>NULL</i>":""),($n["auto_increment"]?" <i>".'Auto Increment'."</i>":""),(isset($n["default"])?" <span title='".'Default value'."'>[<b>".($n["generated"]||$n["default_sql"]?"<code class='sql jush-".JUSH."'>".shorten_utf8(preg_replace('~\s+~',' ',ltrim($n["default"])),80,"</code>"):h($n["default"]))."</b>]</span>":""),(support("comment")?"<td>".adminer()->commentValue('COLUMN',$n["comment"]):""),"\n";}echo"</table>\n","</div>\n";}function
tableIndexesPrint(array$w,array$Nm){$xj=false;foreach($w
as$B=>$v)$xj|=!!$v["partial"];echo"<table>\n";$Bc=first(driver()->indexAlgorithms($Nm));foreach($w
as$B=>$v){ksort($v["columns"]);$jk=[];foreach($v["columns"]as$x=>$X)$jk[]="<i>".h($X)."</i>".($v["lengths"][$x]?"(".h($v["lengths"][$x]).")":"").($v["descs"][$x]?" DESC":"");echo"<tr title='".h($B)."'>","<th>".h($v["type"]).($Bc&&$v['algorithm']!=$Bc?" (".h($v['algorithm']).")":""),"<td>".implode(", ",$jk).($v["invalid"]?" <span class='error'>INVALID</span>":"");if($xj)echo"<td>".($v['partial']?"<code class='sql jush-".JUSH."'>WHERE ".h($v['partial']):"");echo"\n";}echo"</table>\n";}function
namePattern($V){if($V=="FOREIGN"||$V=="CHECK")return"";if($V=="TRIGGER")return"{table}_{timing}{event}";return(JUSH=="sql"?"":"{table}_")."{columns}";}function
selectColumnInput($c,array$e,$Y="",$Pj=""){return
select_input($c,$e,$Y,$Pj);}function
selectColumnsPrint(array$M,array$e){print_fieldset("select",'Select',$M);$s=0;$M[""]=[];foreach($M
as$x=>$X){$X=idx($_GET["columns"],$x,[]);$d=adminer()->selectColumnInput(" name='columns[$s][col]' aria-labelledby='legend-select' data-default=''".on('change',($x!==""?'selectFieldChange':'selectAddRow')),$e,$X["col"]);echo"<div>".(driver()->functions||driver()->grouping?html_select("columns[$s][fun]",[-1=>""]+array_filter(['Functions'=>driver()->functions,'Aggregation'=>driver()->grouping]),$X["fun"]," data-default=''".on('change',($x!==""?'helpClose':'selectFunAddRow')).on_help_value(' (.*)|$','($1)'),'legend-select')."($d)":$d)."</div>\n";$s++;}echo"</div></fieldset>\n";}function
selectSearchPrint(array$Z,array$e,array$w,$Nm=null){print_fieldset("search",'Search',$Z);foreach($w
as$s=>$v){if($v["type"]=="FULLTEXT")echo"<div>(<i>".implode("</i>, <i>",array_map('Adminer\h',$v["columns"]))."</i>) ".h(driver()->fulltextOperator)," <input type='search' name='fulltext[".h($s)."]' aria-labelledby='legend-search'"." value='".h(idx($_GET["fulltext"],$s))."' data-default=''".on('input','selectFieldChange').">",(JUSH=='sql'?checkbox("boolean[$s]",1,isset($_GET["boolean"][$s]),"BOOL"):''),"</div>\n";}$Qi=adminer()->operators($Nm);foreach(array_merge((array)$_GET["where"],[[]])as$s=>$X){$s=number($s);if(!$X||(("$X[col]$X[val]"!=""||preg_match('~NULL$~',$X["op"]))&&in_array($X["op"],$Qi)))echo"<div>".adminer()->selectColumnInput(" name='where[$s][col]' aria-labelledby='legend-search' data-default=''".on('change',($X?'selectFieldChange':'selectAddRow')),$e,$X["col"],"(".'anywhere'.")"),html_select("where[$s][op]",$Qi,$X["op"]," data-default='".h(first($Qi))."'".on('change','selectFirstChange'),'legend-search'),"<input type='search' name='where[$s][val]' aria-labelledby='legend-search' value='".h($X["val"])."' data-default=''".on('input','selectFirstChange').on('keydown','selectSearchKeydown').on('search','selectSearchSearch').">","</div>\n";}echo"</div></fieldset>\n";}function
selectOrderPrint(array$C,array$e,array$w){print_fieldset("sort",'Sort',$C);$s=0;foreach((array)$_GET["order"]as$x=>$X){if($X!=""){echo"<div>".adminer()->selectColumnInput(" name='order[$s]' aria-labelledby='legend-sort' data-default=''".on('change','selectFieldChange'),$e,$X),checkbox("desc[$s]",1,isset($_GET["desc"][$x]),'descending')."</div>\n";$s++;}}echo"<div>".adminer()->selectColumnInput(" name='order[$s]' aria-labelledby='legend-sort' data-default=''".on('change','selectAddRow'),$e),checkbox("desc[$s]",1,false,'descending')."</div>\n","</div></fieldset>\n";}function
selectLimitPrint($z){echo"<fieldset><legend id='legend-limit'>".'Limit'."</legend><div>","<input type='number' name='limit' class='size' aria-labelledby='legend-limit' value='".h($z?:"")."' data-default='50'".on('input','selectFieldChange').">","</div></fieldset>\n";}function
selectLengthPrint($nn){echo"<fieldset><legend id='legend-length'>".'Text length'."</legend><div>","<input type='number' name='text_length' class='size' aria-labelledby='legend-length' value='".h($nn)."' data-default='100'>","</div></fieldset>\n";}function
selectActionPrint(array$w){echo"<fieldset><legend>".'Action'."</legend><div>","<input type='submit' value='".'Select'."'>"," <span id='noindex' title='".'Full table scan'."'></span>","<script".nonce().">\n","const indexColumns = ";$e=[];foreach($w
as$v){$rc=reset($v["columns"]);if($v["type"]!="FULLTEXT"&&$rc)$e[$rc]=1;}$e[""]=1;foreach($e
as$x=>$X)json_row($x);echo";\n","selectFieldChange.call(qs('#form')['select']);\n","</script>\n","</div></fieldset>\n";}function
selectCommandPrint(){return!information_schema(DB);}function
selectImportPrint(){return!information_schema(DB);}function
selectEmailPrint(array$sd,array$e){}function
selectColumnsProcess(array$e,array$w){$M=[];$Oe=[];foreach((array)$_GET["columns"]as$x=>$X){if($X["fun"]=="count"||($X["col"]!=""&&(!$X["fun"]||in_array($X["fun"],driver()->functions)||in_array($X["fun"],driver()->grouping)))){$M[$x]=apply_sql_function($X["fun"],($X["col"]!=""?idf_escape($X["col"]):"*"));if(!in_array($X["fun"],driver()->grouping))$Oe[]=$M[$x];}}return[$M,$Oe];}function
selectSearchProcess(array$o,array$w,$Nm=null){$I=[];foreach($w
as$s=>$v){if($v["type"]=="FULLTEXT"&&idx($_GET["fulltext"],$s)!="")$I[]=driver()->fulltextSql($s,$v,$_GET["fulltext"][$s],isset($_GET["boolean"][$s]));}$Qi=adminer()->operators($Nm);foreach((array)$_GET["where"]as$x=>$X){$X+=["col"=>"","op"=>first($Qi),"val"=>""];$_GET["where"][$x]=$X;$Eb=$X["col"];if(("$Eb$X[val]"!=""||preg_match('~NULL$~',$X["op"]))&&in_array($X["op"],$Qi)){if($X["op"]=="SQL"&&(!$_POST||!verify_token()))SqlDb::$untrusted=true;$Rb=[];foreach(($Eb!=""?[$Eb=>idx($o,$Eb,[])]:$o)as$B=>$n){if($Eb!=""||is_searchable($n,$X))$Rb[]=adminer()->selectSearchCondition(driver()->convertSearch(idf_escape($B),$X,$n),$X["op"],$X["val"]);}$I[]=(count($Rb)==1?$Rb[0]:($Rb?"(".implode(" OR ",$Rb).")":"1 = 0"));}}return$I;}function
selectSearchCondition($d,$Mi,$X){if(preg_match('~IN$~',$Mi))return"$d $Mi ".($X!=""?process_in($X):"(NULL)");if($Mi=="BETWEEN")return"$d $Mi ".process_between($X);if($Mi=="SQL")return"$d $X";if(preg_match('~^(I?LIKE) %%$~',$Mi,$A))return"$d $A[1] ".q("%$X%");if($Mi=="FIND_IN_SET")return"$Mi(".q($X).", $d)";return"$d $Mi".(!preg_match('~NULL$~',$Mi)?" ".q($X):"");}function
selectOrderProcess(array$o,array$w){$I=[];foreach((array)$_GET["order"]as$x=>$X){if($X!=""){$r=preg_match('~^((COUNT\(DISTINCT |([A-Z0-9_]+)\()(`(?:[^`\\\\]|``)+`|"(?:[^"\\\\]|"")+")\)|COUNT\(\*\))$~',$X,$A)&&($A[3]==""||in_array(strtolower($A[3]),array_merge(driver()->functions,driver()->grouping)));$I[]=($r?$X:idf_escape($X)).(isset($_GET["desc"][$x])?" DESC".(JUSH=='pgsql'&&(!isset($o[$X])||$o[$X]["null"])?" NULLS LAST":""):"");}}return$I;}function
selectLimitProcess(){return(isset($_GET["limit"])?intval($_GET["limit"]):50);}function
selectLengthProcess(){return(isset($_GET["text_length"])?"$_GET[text_length]":"100");}function
selectEmailProcess(array$Z,array$ve){return
false;}function
selectQueryBuild(array$M,array$Z,array$Oe,array$C,$z,$D){return"";}function
executeQuery($G,$ib){return$ib();}function
messageQuery($G,$pn,$Xd=false){restart_session();$of=&get_session("queries");if(!idx($of,$_GET["db"]))$of[$_GET["db"]]=[];if(strlen($G)>1e6)$G=preg_replace('~[\x80-\xFF]+$~','',substr($G,0,1e6))."\n…";$of[$_GET["db"]][]=[$G,time(),$pn];$pm="sql-".count($of[$_GET["db"]]);$I="<a href='#$pm' class='toggle'>".'SQL command'."</a> ".copy_icon()."\n";if(!$Xd&&($Jo=driver()->warnings())){$t="warnings-".count($of[$_GET["db"]]);$I="<a href='#$t' class='toggle'>".'Warnings'."</a>, $I<div id='$t' class='hidden'>\n$Jo</div>\n";}return" <span class='time'>".@date("H:i:s")."</span>"." $I<div id='$pm' class='hidden'><pre><code class='jush-".JUSH."'".(utf8_length($G)>1e4?" data-full='".h($G)."'":"").">".shorten_utf8($G,1e4)."</code></pre>".($pn?" <span class='time'>($pn)</span>":'').(support("sql")?'<p><a href="'.h(str_replace("db=".url_escape(DB),"db=".url_escape($_GET["db"]),ME).'sql=&history='.(count($of[$_GET["db"]])-1)).'">'.'Edit'.'</a>':'').'</div>';}function
error(){return
error();}function
editRowPrint($S,array$o,$J,$fo,$G='',$pn=''){echo($G!=""?"<p><code class='sql jush-".JUSH."'>".h(str_replace("\n"," ",$G))."</code> <span class='time'>($pn)</span>\n":"");}function
editFunctions(array$n){$I=($n["null"]?"NULL/":"");$ef=isset($_GET["select"])||where($_GET);foreach([driver()->insertFunctions,driver()->editFunctions]as$x=>$Ie){if(!$x||(!isset($_GET["call"])&&$ef)){foreach($Ie
as$Lj=>$X){if(!$Lj||preg_match("~$Lj~",$n["type"]))$I
.="/$X";}}if($x&&$Ie&&!preg_match('~set|bool~',$n["type"])&&!is_blob($n))$I
.="/SQL";}if($n["auto_increment"]&&!$ef)$I='Auto Increment';return
explode("/",$I);}function
editInput($S,array$n,$c,$Y){if($n["type"]=="enum")return(isset($_GET["select"])?"<label><input type='radio'$c value='orig' checked><i>".'original'."</i></label> ":"").enum_input("radio",$c,$n,$Y,"NULL");return"";}function
editHint($S,array$n,$Y){return"";}function
processInput(array$n,$Y,$r=""){if($r=="SQL")return$Y;$B=$n["field"];$I=q($Y);if(preg_match('~^(now|getdate|uuid)$~',$r))$I="$r()";elseif(preg_match('~^current_(date|timestamp)$~',$r))$I=$r;elseif(preg_match('~^([+-]|\|\|)$~',$r))$I=idf_escape($B)." $r $I";elseif(preg_match('~^[+-] interval$~',$r))$I=idf_escape($B)." $r ".(preg_match("~^(\\d+|'[0-9.: -]') [A-Z_]+\$~i",$Y)&&JUSH!="pgsql"?$Y:$I);elseif(preg_match('~^(addtime|subtime|concat)$~',$r))$I="$r(".idf_escape($B).", $I)";elseif(preg_match('~^(md5|sha1|password|encrypt)$~',$r))$I="$r($I)";return
unconvert_field($n,$I);}function
dumpOutput(){$I=['text'=>'open','file'=>'save'];if(function_exists('gzencode'))$I['gz']='gzip';return$I;}function
dumpFormat(){return(support("dump")?['sql'=>'SQL']:[])+['csv'=>'CSV,','csv;'=>'CSV;','tsv'=>'TSV'];}function
dumpPrint(){}function
dumpDatabase($k){}function
dumpTable($S,$Dm,$jg=0){if($_POST["format"]!="sql"){echo"\xef\xbb\xbf";if($Dm)dump_csv(array_keys(fields($S)));}else{if($jg==2){$o=[];foreach(fields($S)as$B=>$n)$o[]=idf_escape($B)." ".full_type_sql($n);$i="CREATE TABLE ".table($S)." (".implode(", ",$o).")";}else$i=create_sql($S,$_POST["auto_increment"],$Dm);set_utf8mb4($i);if($Dm&&$i){if(($Dm=="DROP+CREATE"&&!function_exists('Adminer\drop_sql'))||$jg==1)echo"DROP ".($jg==2?"VIEW":"TABLE")." IF EXISTS ".table($S).";\n";if($jg==1)$i=remove_definer($i);echo"$i;\n\n";}}}function
dumpData($S,$Dm,$G,array$M=[],array$Z=[],array$Oe=[],array$C=[]){if($Dm){$hh=(JUSH=="sqlite"?0:1048576);$o=[];$yf=false;if($_POST["format"]=="sql"){if($Dm=="TRUNCATE+INSERT"&&!function_exists('Adminer\truncate_all_sql'))echo
truncate_sql($S).";\n";$o=fields($S);if(JUSH=="mssql"){foreach($o
as$n){if($n["auto_increment"]){echo"SET IDENTITY_INSERT ".table($S)." ON;\n";$yf=true;break;}}}}$H=($G!=""?connection()->query($G,1):driver()->select($S,($M?:["*"]),$Z,$Oe,$C,0));if($H){$Uf="";$cb="";$sg=[];$Je=[];$nj="";$Fm="";$be=($S!=''?'fetch_assoc':'fetch_row');$ic=0;while($J=$H->$be()){if(!$sg){$Ao=[];foreach($J
as$X){$n=$H->fetch_field();if(idx($o[$n->name],'generated')||(JUSH=="mssql"&&isset($o[$n->name])&&!isset($o[$n->name]["privileges"]["insert"]))){$Je[$n->name]=true;continue;}$sg[]=$n->name;if(JUSH=="pgsql"&&isset($o[$n->name])&&is_identity_always($o[$n->name]))$nj=" OVERRIDING SYSTEM VALUE";$x=idf_escape($n->name);$Ao[]="$x = VALUES($x)";}$Fm=($Dm=="INSERT+UPDATE"?"\nON DUPLICATE KEY UPDATE ".implode(", ",$Ao):"").";\n";}foreach($J
as$x=>$X){if(is_array($X))$J[$x]=json_encode($X,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);}if($_POST["format"]!="sql"){if($Dm=="table"){dump_csv($sg);$Dm="INSERT";}dump_csv($J);}else{if(!$Uf)$Uf="INSERT INTO ".table($S)." (".implode(", ",array_map('Adminer\idf_escape',$sg)).")$nj VALUES";foreach($J
as$x=>$X){if($Je[$x]){unset($J[$x]);continue;}$n=$o[$x];$J[$x]=($X===null?"NULL":($X===false?0:unconvert_field($n,preg_match(number_type(),$n["type"])&&!preg_match('~\[~',$n["full_type"])&&is_numeric($X)?$X:(!is_blob($n)||is_utf8($X)?q($X):driver()->quoteBinary($X)))));}$nl=($hh?"\n":" ")."(".implode(",\t",$J).")";if(!$cb)$cb=$Uf.$nl;elseif(JUSH=='mssql'?$ic%1000!=0:strlen($cb)+4+strlen($nl)+strlen($Fm)<$hh)$cb
.=",$nl";else{echo$cb.$Fm;$cb=$Uf.$nl;}}$ic++;}if($cb)echo$cb.$Fm;}elseif($_POST["format"]=="sql")echo"-- ".str_replace("\n"," ",connection()->error)."\n";else
dump_csv([connection()->error]);if($yf)echo"SET IDENTITY_INSERT ".table($S)." OFF;\n";}}function
dumpFilename($wf){return
friendly_url($wf!=""?$wf:(SERVER?:"localhost"));}function
dumpHeaders($wf,$Nh=false){$mj=$_POST["output"];$Sd=(preg_match('~sql~',$_POST["format"])?"sql":($Nh?"tar":"csv"));header("Content-Type: ".($mj=="gz"?"application/x-gzip":($Sd=="tar"?"application/x-tar":($Sd=="sql"||$mj!="file"?"text/plain":"text/csv")."; charset=utf-8")));if($mj=="gz"){ob_start(function($R){return
gzencode($R);},1e6);}return$Sd;}function
dumpFooter(){if($_POST["format"]=="sql")echo"-- ".gmdate("Y-m-d H:i:s e")."\n";}function
importServerPath(){return"adminer.sql";}function
importPrint(){}function
importProcess(){return
false;}function
homepage(){echo'<p class="links">'.($_GET["ns"]==""&&support("database")?'<a href="'.h(ME).'database=">'.'Alter database'."</a>\n":""),(support("scheme")?"<a href='".h(ME)."scheme='>".($_GET["ns"]!=""?'Alter schema':'Create schema')."</a>\n":""),($_GET["ns"]!==""?'<a href="'.h(ME).'schema=">'.'Database schema'."</a>\n":""),(support("privileges")?"<a href='".h(ME)."privileges='>".'Privileges'."</a>\n":"");if($_GET["ns"]!=="")echo(support("routine")?"<a href='#routines'>".'Routines'."</a>\n":""),(support("sequence")?"<a href='#sequences'>".'Sequences'."</a>\n":""),(support("type")?"<a href='#user-types'>".'User types'."</a>\n":""),(support("event")?"<a href='#events'>".'Events'."</a>\n":"");return
true;}function
tablesColumns(array$e){return$e;}function
navigation($Fh){echo"<h1>".adminer()->name()." <span class='version'>".VERSION;$ii=$_COOKIE["adminer_version"];$Do=(version_compare(VERSION,$ii)<0?h($ii):"").version_iframe();echo" <a href='https://www.adminer.org/#download'".target_blank()." id='version'".($Do?"":" hidden").">$Do</a>".next_release(),"</span></h1>\n";if($Fh=="auth"){$mj="";foreach((array)$_SESSION["pwds"]as$Co=>$Ul){foreach($Ul
as$N=>$uo){$B=h(get_setting("vendor-$Co-$N")?:get_driver($Co));foreach($uo
as$W=>$E){if($B&&$E!==null){$_c=$_SESSION["db"][$Co][$N][$W];foreach(($_c?array_keys($_c):[""])as$k)$mj
.="<li><a href='".h(auth_url($Co,$N,$W,$k))."'>($B) ".h("$W@").($N!=""?adminer()->serverName($N):"").h($k!=""?" - $k":"")."</a>\n";}}}}if($mj)echo"<ul id='logins'".on('mouseover','menuOver').on('mouseout','menuOut').">\n$mj</ul>\n";}else{$U=[];if($_POST&&!$Fh&&DB!=""){connection()->select_db(DB);if(support("scheme")&&$_GET["ns"]!="")set_schema($_GET["ns"]);}if($_GET["ns"]!==""&&!$Fh&&DB!="")$U=table_status('',true);adminer()->syntaxHighlighting($U);adminer()->databasesPrint($Fh);$ja=[];if(DB==""||!$Fh){if(support("sql")){$ja['sql']="<a href='".h(ME)."sql='".bold(isset($_GET["sql"])&&!isset($_GET["import"])).">".'SQL command'."</a>";$ja['import']="<a href='".h(ME)."import='".bold(isset($_GET["import"])).">".'Import'."</a>";}$ja['dump']="<a href='".h(ME)."dump=".url_escape(isset($_GET["table"])?$_GET["table"]:$_GET["select"])."' id='dump'".bold(isset($_GET["dump"])).">".'Export'."</a>";}$Df=$_GET["ns"]!==""&&!$Fh&&DB!="";if($Df&&function_exists('Adminer\alter_table'))$ja['create']='<a href="'.h(ME).'create="'.bold($_GET["create"]==="").">".'Create table'."</a>";$ja=adminer()->menuActions($ja,$Fh);echo($ja?"<p class='links'>\n".implode("\n",$ja)."\n":"");$yl=[];if($Df){if(function_exists('Adminer\alter_table'))$yl[]=['Create table',ME."create="];if(support("view"))$yl[]=['Create view',ME."view="];$yl[]=['Database schema',ME."schema="];$ae=['routine'=>['routines','Routines'],'sequence'=>['sequences','Sequences'],'type'=>['user-types','User types'],'event'=>['events','Events'],];foreach($ae
as$Zd=>$xl){if(support($Zd))$yl[]=[$xl[1],substr(ME,0,-1)."#$xl[0]"];}}if(DB!=""&&!$Fh&&support("extension"))$yl[]=['Extensions',preg_replace('~&ns=[^&]*~','',ME)."ns=#extensions"];$Tl=['privileges'=>'Privileges','processlist'=>'Process list','variables'=>'Variables','status'=>'Status',];foreach($Tl
as$x=>$X){if(support($x))$yl[]=[$X,preg_replace('~&(db|ns)=[^&]*~','',ME)."$x="];}echo($yl?script("jumpSections.unshift(...".json_encode($yl,JSON_UNESCAPED_UNICODE).");"):"");if($Df){if($U)adminer()->tablesPrint($U);else
echo"<p class='message'>".'No tables.'."</p>\n";}}}function
syntaxHighlighting(array$U){echo
script_src(preg_replace("~\\?.*~","",ME)."?file=jush.js&version=6.3.5+86b3a5ff",true);$Ih=preg_replace('~<(?=/script)~i','<\\',Driver::jushModule());echo($Ih?script("addEventListener('DOMContentLoaded', () => {\n$Ih\n});"):"");if(support("sql")){echo"<script".nonce().">\n";if($U){$Rg=[];foreach($U
as$S=>$V)$Rg[]=js_escape_re($S);echo"var jushLinks = { ".JUSH.":";json_row(js_escape(ME).(support("table")?"table":"select").'=$&','/\b(?<!\$)('.implode('|',$Rg).')(?!\$)\b/g',false);$rm=["sql","check","event","procedure","trigger","view","type","table","processlist"];if(support("routine")&&array_intersect_key($_GET,array_flip($rm))){foreach(routines()as$J)json_row(js_escape(ME).'function='.url_escape($J["SPECIFIC_NAME"]).'&name=$&','/\b'.js_escape_re($J["ROUTINE_NAME"]).'(?=["`\]]?\()/g',false);}json_row('');echo"};\n";foreach(["bac","bra","sqlite_quo","mssql_bra"]as$X)echo"jushLinks.$X = jushLinks.".JUSH.";\n";if(array_intersect_key($_GET,array_flip(["sql","check","event","procedure","trigger","view"]))){$zm=(isset($_GET["trigger"])?['INSERT INTO','UPDATE','DELETE FROM']:(isset($_GET["check"])?[]:(isset($_GET["view"])?['SELECT']:null)));$Na=Driver::jushAutocomplete($U,$zm);echo($Na?"addEventListener('DOMContentLoaded', () => { autocompleter = $Na; });\n":"");}}echo"</script>\n";}echo
script("syntaxHighlighting('".doc_version()."', '".connection()->flavor."');");}function
databasesPrint($Fh){if(support("single_db"))return;$j=adminer()->databases();if(DB&&$j&&!in_array(DB,$j))array_unshift($j,DB);echo"<form>\n<p id='dbs'>\n";hidden_fields_get();$xc=on('mousedown','dbMouseDown').on('change','dbChange');echo"<label title='".'Database'."'>".'DB'.": ".($j?html_select("db",[""=>""]+group_system($j),DB,$xc):"<input name='db' value='".h(DB)."' autocapitalize='off' size='19'>\n")."</label>","<input type='submit' value='".'Use'."'".($j?" class='hidden'":"").">\n";if(support("scheme")){if($Fh!="db"&&DB!="")echo"<br><label>".'Schema'.": ".html_select("ns",[""=>""]+group_system(adminer()->schemas(),true),$_GET["ns"],$xc)."</label>";}foreach(["import","sql","schema","dump","privileges"]as$X){if(isset($_GET[$X])){echo
input_hidden($X);break;}}echo"</p></form>\n";}function
menuActions(array$ja,$Fh){return$ja;}function
tablesPrint(array$U){echo"<ul id='tables'".on('mouseover','menuOver').on('mouseout','menuOut').">";foreach($U
as$S=>$Q){$S="$S";$B=adminer()->tableName($Q);if($B!=""&&!$Q["dependent"])echo'<li><a href="'.h(ME).'select='.url_escape($S).'"'.bold($_GET["select"]==$S||$_GET["edit"]==$S,"select hover")." title='".'Select data'."'>".'select'."</a> ",(support("table")||support("indexes")?'<a href="'.h(ME).'table='.url_escape($S).'"'.bold(in_array($S,[$_GET["table"],$_GET["create"],$_GET["indexes"],$_GET["foreign"],$_GET["trigger"],$_GET["check"],$_GET["view"]]),(is_view($Q)?"view":"structure"))." title='".'Show structure'."'>$B</a>":"<span>$B</span>")."\n";}echo"</ul>\n";}function
showVariables(){return
show_variables();}function
showStatus(){return
show_status();}function
processList(){return
process_list();}function
killProcess($t){return
kill_process($t);}function
formatSizeValue($X){return
format_number($X);}}class
Plugins{private
static$append=['backwardKeys'=>true,'config'=>true,'dumpFormat'=>true,'dumpOutput'=>true,'editFunctions'=>true,'editRowPrint'=>true,];var$plugins;var$disabled=[];var$drivers=[];var$driverFiles=[];var$error='';private$hooks=[];function
__construct($Tj){$dd=SqlDriver::$drivers;$kf=" href='https://www.adminer.org/plugins/#use'".target_blank();if($Tj===null){$Tj=[];$Va="adminer-plugins";if(is_dir($Va)){foreach(glob("$Va/*.php")as$p){$he=SqlDriver::$drivers;$this->includeOnce($p);foreach(array_diff_key(SqlDriver::$drivers,$he)as$t=>$B)$this->driverFiles[$t]=$p;}}if(file_exists("$Va.php")){$Ff=$this->includeOnce("$Va.php");if(is_array($Ff)){foreach($Ff
as$x=>$Qj)$Tj[is_object($Qj)?get_class($Qj):$x]=$Qj;}else$this->error
.=sprintf('%s must <a%s>return an array</a>.',"<b>$Va.php</b>",$kf)."<br>";}foreach(get_declared_classes()as$_b){if(!$Tj[$_b]&&(preg_match('~^Adminer\w~i',$_b)||is_subclass_of($_b,'Adminer\Plugin'))){$Kk=new
\ReflectionClass($_b);$Zb=$Kk->getConstructor();if($Zb&&$Zb->getNumberOfRequiredParameters())$this->error
.=sprintf('<a%s>Configure</a> %s in %s.',$kf,"<b>$_b</b>","<b>$Va.php</b>")."<br>";else$Tj[$_b]=new$_b;}}}$Zf=array_filter($Tj,function($Qj){return!is_object($Qj);});if($Zf){$this->error
.=sprintf('Every plugin must <a%s>be an object</a>.',$kf)."<br>";$Tj=array_diff_key($Tj,$Zf);}$Jm=get_setting("plugins","adminer_config");foreach($Tj
as$x=>$Qj){if($Qj
instanceof
Plugin&&$Qj::$optional){$xm=idx($Jm,get_class($Qj));if($xm!==null?!$xm:!$Qj->enabled){$this->disabled[]=$Qj;unset($Tj[$x]);}}}$this->drivers=array_diff_key(SqlDriver::$drivers,$dd);$this->plugins=$Tj;$oa=new
Adminer;$Tj[]=$oa;$Kk=new
\ReflectionObject($oa);foreach($Kk->getMethods()as$Bh){foreach($Tj
as$Qj){$B=$Bh->getName();if(method_exists($Qj,$B))$this->hooks[$B][]=$Qj;}}}function
includeOnce($p){return
include_once"./$p";}static
function
pluginName($Qj){return
preg_replace('~^ Adminer\\\\? ~','',preg_replace('~[A-Z]~',' $0',get_class($Qj)));}static
function
describe($Qj){$Lc=(method_exists($Qj,'description')?$Qj->description():"");if(!$Lc){$Kk=new
\ReflectionObject($Qj);if(preg_match('~^/[\s*]+(.+?)(?:\s*\*/)?$~m',$Kk->getDocComment(),$A))$Lc=$A[1];}$sl=(method_exists($Qj,'screenshot')?$Qj->screenshot():"");return
h($Lc).($sl?($Lc?" ":"")."(<a href='".h($sl)."'".target_blank().">".'screenshot'."</a>)":"");}static
function
checksum($p){$ge=str_replace("\r","",file_get_contents($p));$ge=preg_replace('~\n\tprotected \$translations = array\(.*?\n\t\);~s','',$ge);return
dechex(crc32($ge));}function
checksums(){$ie=array_values($this->driverFiles);foreach($this->plugins
as$Qj){$Kk=new
\ReflectionObject($Qj);$ie[]=$Kk->getFileName();}$I=[];foreach($ie
as$p)$I[basename($p,'.php')]=self::checksum($p);return$I;}static
function
officialChecksums(){return['adminer.js'=>'a0599090','backward-keys'=>'1c017d59','before-unload'=>'9674d220','config'=>'bd5d79e5','dark-switcher'=>'8c201319','database-hide'=>'e304a899','designs'=>'c0a56b18','donation'=>'365aa745','dump-alter'=>'896b579e','dump-bz2'=>'c0d6de78','dump-date'=>'512aad63','dump-json'=>'f8aa6b99','dump-xml'=>'aedd2d3a','dump-zip'=>'96882e78','edit-foreign'=>'d04a0ac8','edit-textarea'=>'a178d7d9','editor-setup'=>'a7dc3a37','editor-views'=>'5c12b185','enum-option'=>'e9005cb0','file-upload'=>'c73ea1dd','foreign-system'=>'634ce119','frames'=>'b0e1d11a','highlight-codemirror'=>'ada4b569','highlight-monaco'=>'95cf93b3','highlight-prism'=>'19933b19','import-csv'=>'ecdf0092','login-ip'=>'57ce81f5','login-otp'=>'d8ae9ea2','login-passkey'=>'c14ec766','login-password-less'=>'e150daac','login-reverse-proxy'=>'24558ea2','login-servers'=>'3bf04d85','login-ssl'=>'c49b04dc','login-table'=>'f3b6e8e','menu-links'=>'55b9b15c','name-patterns'=>'84c10d09','remote-color'=>'c5e74631','row-numbers'=>'aed57871','select-email'=>'c33a2661','select-expression'=>'d743138e','select-foreign'=>'2c6bb6c3','select-image'=>'19dd2499','slugify'=>'7b422f0e','sql-gemini'=>'d65d01df','sql-log'=>'b9aa4ea6','sql-url-length'=>'cd70f1a0','table-indexes-structure'=>'e0b1433','table-structure'=>'f71ec61b','tables-filter'=>'2729bf7','timeout'=>'9e9bce60','version-github'=>'cd5337db','version-noverify'=>'966937e9','clickhouse'=>'86349dfc','elastic'=>'bd58c6f1','firebird'=>'43b76aae','igdb'=>'f5829009','imap'=>'bf453795','mongo'=>'5ba1893c','redis'=>'5ffa6741','simpledb'=>'b32161b0',];}function
__call($B,array$uj){$Da=[];foreach($uj
as$x=>$X)$Da[]=&$uj[$x];$I=null;foreach($this->hooks[$B]as$Qj){$Y=call_user_func_array([$Qj,$B],$Da);if($Y!==null){if(!self::$append[$B])return$Y;$I=$Y+(array)$I;}}return$I;}}abstract
class
Plugin{static$optional=false;var$enabled=true;protected$translations=[];function
disable(){$this->enabled=false;return$this;}function
description(){return$this->lang('');}function
screenshot(){return"";}protected
function
lang($u,$si=null){$Da=func_get_args();$Da[0]=idx($this->translations[LANG],$u)?:$u;return
call_user_func_array('Adminer\lang_format',$Da);}}class
Password{private$password_hash;private$password_matches=null;function
__construct($Hj){$this->password_hash=$Hj;}function
description(){return'Require a password verified by Adminer';}function
credentials(){$E=get_password();return[SERVER,$_GET["username"],($this->passwordMatches($E)&&!password_required()?"":$E)];}function
login($Wg,#[\SensitiveParameter]
$E){if($this->passwordMatches($E))return
true;if(!Driver::$passwords||!password_required())return
false;}protected
function
passwordMatches($E){if($this->password_matches===null)$this->password_matches=(function_exists('password_verify')&&password_verify(strval($E),$this->password_hash));return$this->password_matches;}}Adminer::$instance=(function_exists('adminer_object')?adminer_object():(is_dir("adminer-plugins")||file_exists("adminer-plugins.php")?new
Plugins(null):new
Adminer));SqlDriver::$drivers=["server"=>"MySQL / MariaDB"]+SqlDriver::$drivers;if(!defined('Adminer\DRIVER')){define('Adminer\DRIVER',"server");if(extension_loaded("mysqli")&&$_GET["ext"]!="pdo"){class
Db
extends
\mysqli{static$instance;var$extension="MySQLi",$flavor='';function
__construct(){parent::init();}function
attach(array$N,$W,#[\SensitiveParameter]
$E){mysqli_report(MYSQLI_REPORT_OFF);$Uj=$N["port"];$ud=("$N[host]$Uj$N[socket]"=="");$wm=adminer()->connectSsl();$po=($wm&&($wm['key']||$wm['cert']||$wm['ca']||isset($wm['verify'])));if($po)$this->ssl_set($wm['key'],$wm['cert'],$wm['ca'],'','');$I=@$this->real_connect((!$ud?$N["host"]:ini_get("mysqli.default_host")),(!$ud||$W!=""?$W:ini_get("mysqli.default_user")),(!$ud||$W.$E!=""?$E:ini_get("mysqli.default_pw")),null,($Uj!=""?intval($Uj):ini_get("mysqli.default_port")),($Uj!=""?null:$N["socket"]),($po?($wm['verify']!==false?MYSQLI_CLIENT_SSL:64):0));$this->options(MYSQLI_OPT_LOCAL_INFILE,0);return($I?'':$this->error);}function
set_charset($pb){if($this->send_charset($pb))return
true;$this->send_charset('utf8');return$this->query("SET NAMES $pb");}private
function
send_charset($pb){return
adminer()->executeQuery("SET NAMES $pb",function()use($pb){return
parent::set_charset($pb);});}function
select_db($wc){return
adminer()->executeQuery("USE ".idf_escape($wc),function()use($wc){return
parent::select_db($wc);});}function
query($G,$Yk=MYSQLI_STORE_RESULT){return
adminer()->executeQuery($G,function()use($G,$Yk){return
parent::query($G,$Yk);});}function
multi_query($G){return
adminer()->executeQuery($G,function()use($G){return
parent::multi_query($G);});}function
next_result(){return
self::more_results()&&(parent::next_result()||$this->errno);}function
quote($R){return"'".$this->escape_string($R)."'";}function
inTransaction(){return
false;}function
begin(){return(method_exists($this,'begin_transaction')?adminer()->executeQuery("BEGIN",function(){return$this->begin_transaction();}):!!$this->query("BEGIN"));}function
commit($qe=0,$B=null){return
adminer()->executeQuery("COMMIT",function(){return
parent::commit();});}function
rollback($qe=0,$B=null){return
adminer()->executeQuery("ROLLBACK",function(){return
parent::rollback();});}}}elseif(extension_loaded("mysql")&&!((ini_bool("sql.safe_mode")||ini_bool("mysql.allow_local_infile"))&&extension_loaded("pdo_mysql"))){class
Db
extends
SqlDb{private$link;function
attach(array$N,$W,#[\SensitiveParameter]
$E){if(ini_bool("mysql.allow_local_infile"))return
sprintf('Disable %s or enable the %s or %s extension.',"'mysql.allow_local_infile'","MySQLi","PDO_MySQL");$Uj="$N[port]$N[socket]";$B=$N["host"].($Uj!=""?":$Uj":"");$this->link=@mysql_connect(($B!=""?$B:ini_get("mysql.default_host")),($B.$W!=""?$W:ini_get("mysql.default_user")),($B.$W.$E!=""?$E:ini_get("mysql.default_password")),true,131072);if(!$this->link)return
mysql_error();$this->server_info=mysql_get_server_info($this->link);return'';}function
set_charset($pb){return$this->send_charset($pb)||$this->send_charset('utf8');}private
function
send_charset($pb){return
adminer()->executeQuery("SET NAMES $pb",function()use($pb){return
mysql_set_charset($pb,$this->link);});}function
quote($R){return"'".mysql_real_escape_string($R,$this->link)."'";}function
select_db($wc){return
adminer()->executeQuery("USE ".idf_escape($wc),function()use($wc){return
mysql_select_db($wc,$this->link);});}function
query($G,$Un=false){$H=adminer()->executeQuery($G,function()use($G,$Un){return@($Un?mysql_unbuffered_query($G,$this->link):mysql_query($G,$this->link));});$this->error="";if(!$H){$this->errno=mysql_errno($this->link);$this->error=mysql_error($this->link);return
false;}if($H===true){$this->affected_rows=mysql_affected_rows($this->link);$this->info=mysql_info($this->link);return
true;}return
new
Result($H);}}class
Result{var$num_rows;private$result;private$offset=0;function
__construct($H){$this->result=$H;$this->num_rows=mysql_num_rows($H);}function
fetch_assoc(){return
mysql_fetch_assoc($this->result);}function
fetch_row(){return
mysql_fetch_row($this->result);}function
fetch_field(){$I=mysql_fetch_field($this->result,$this->offset++);$I->orgtable=$I->table;$I->native_type=idx(["string"=>"varchar","real"=>"double"],$I->type,$I->type);return$I;}}}elseif(extension_loaded("pdo_mysql")){class
Db
extends
PdoDb{var$extension="PDO_MySQL";function
attach(array$N,$W,#[\SensitiveParameter]
$E){$Ui=[\PDO::MYSQL_ATTR_LOCAL_INFILE=>false];if(isset($_GET["select"]))$Ui[1012]=false;$wm=adminer()->connectSsl();if($wm){if($wm['key'])$Ui[\PDO::MYSQL_ATTR_SSL_KEY]=$wm['key'];if($wm['cert'])$Ui[\PDO::MYSQL_ATTR_SSL_CERT]=$wm['cert'];if($wm['ca'])$Ui[\PDO::MYSQL_ATTR_SSL_CA]=$wm['ca'];if(isset($wm['verify']))$Ui[\PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT]=$wm['verify'];}$rf=$N["host"];$Uj=$N["port"];$em=$N["socket"];return$this->dsn("mysql:charset=utf8".($rf!=""?";host=$rf":'').($Uj!=""?";port=$Uj":($em!=""?";unix_socket=$em":"")),$W,$E,$Ui);}function
set_charset($pb){return$this->query("SET NAMES $pb");}function
select_db($wc){return$this->query("USE ".idf_escape($wc));}function
query($G,$Un=false){$this->pdo->setAttribute(\PDO::MYSQL_ATTR_USE_BUFFERED_QUERY,!$Un);return
parent::query($G,$Un);}}}class
Driver
extends
SqlDriver{static$extensions=["MySQLi","MySQL","PDO_MySQL"];static$jush="sql";static$serverSocket=true;var$unsigned=["unsigned","zerofill","unsigned zerofill"];var$functions=["char_length","date","from_unixtime","lower","round","floor","ceil","sec_to_time","time_to_sec","upper"];var$grouping=["avg","count","count distinct","group_concat","max","min","sum"];var$partitionBy=["HASH","LINEAR HASH","KEY","LINEAR KEY","RANGE","LIST"];function
operators($Nm){return["=","<",">","<=",">=","!=","&","LIKE","LIKE %%","REGEXP","IN","BETWEEN","FIND_IN_SET","IS NULL","NOT LIKE","NOT REGEXP","NOT IN","IS NOT NULL","SQL"];}static
function
connect($N,$W,#[\SensitiveParameter]
$E){$g=parent::connect($N,$W,$E);if(is_string($g)){if(function_exists('iconv')&&!is_utf8($g)&&strlen($nl=iconv("windows-1252","utf-8//IGNORE",$g))>strlen($g))$g=$nl;return$g;}$g->set_charset(charset($g));$g->query("SET sql_quote_show_create = 1, autocommit = 1");$g->flavor=(preg_match('~MariaDB~',$g->server_info)?'maria':'mysql');add_driver(DRIVER,($g->flavor=='maria'?"MariaDB":"MySQL"));return$g;}function
__construct(Db$g){parent::__construct($g);$this->types=['Numbers'=>["tinyint"=>3,"smallint"=>5,"mediumint"=>8,"int"=>10,"bigint"=>20,"decimal"=>66,"float"=>12,"double"=>21],'Date and time'=>["date"=>10,"datetime"=>19,"timestamp"=>19,"time"=>10,"year"=>4],'Strings'=>["char"=>255,"varchar"=>65535,"tinytext"=>255,"text"=>65535,"mediumtext"=>16777215,"longtext"=>4294967295],'Lists'=>["enum"=>65535,"set"=>64],'Binary'=>["bit"=>20,"binary"=>255,"varbinary"=>65535,"tinyblob"=>255,"blob"=>65535,"mediumblob"=>16777215,"longblob"=>4294967295],'Geometry'=>["geometry"=>0,"point"=>0,"linestring"=>0,"polygon"=>0,"multipoint"=>0,"multilinestring"=>0,"multipolygon"=>0,"geometrycollection"=>0],];$this->insertFunctions=["char"=>"md5/sha1/password/encrypt/uuid","binary"=>"md5/sha1","date|time"=>"now",];$this->editFunctions=[number_type()=>"+/-","date"=>"+ interval/- interval","time"=>"addtime/subtime","char|text"=>"concat",];if(min_version('5.7.8',10.2,$g))$this->types['Strings']["json"]=4294967295;if(min_version('',10.7,$g)){$this->types['Strings']["uuid"]=128;$this->insertFunctions['uuid']='uuid';}if(min_version('',10.5,$g)){$this->types['Network']["inet6"]=39;if(min_version('','10.10',$g))$this->types['Network']["inet4"]=15;}if(min_version(9,11.7,$g))$this->types['Numbers']["vector"]=16383;if(min_version(5.7,10.2,$g))$this->generated=["STORED","VIRTUAL"];}function
unconvertFunction(array$n){return(preg_match("~binary~",$n["type"])?"<code class='jush-sql'>UNHEX</code>":($n["type"]=="bit"?doc_link(['sql'=>'bit-value-literals.html'],"<code>b''</code>"):($n["type"]=="vector"?"<code class='jush-sql'>".($this->conn->flavor=='maria'?"VEC_FromText":"STRING_TO_VECTOR")."</code>":(preg_match("~geom|point|linestring|polygon~",$n["type"])?"<code class='jush-sql' title='SRID=4326;POINT(1 2)'>".(min_version(8)?"ST_":"")."GeomFromText</code>":""))));}function
insert($S,array$O){return($O?parent::insert($S,$O):queries("INSERT INTO ".table($S)." ()\nVALUES ()"));}function
insertUpdate($S,array$K,array$hk){$e=array_keys(reset($K));$ck="INSERT INTO ".table($S)." (".implode(", ",$e).") VALUES\n";$Ao=[];foreach($e
as$x)$Ao[$x]="$x = VALUES($x)";$Fm="\nON DUPLICATE KEY UPDATE ".implode(", ",$Ao);$Ao=[];$y=0;foreach($K
as$O){$Y="(".implode(", ",$O).")";if($Ao&&(strlen($ck)+$y+strlen($Y)+strlen($Fm)>1e6)){if(!queries($ck.implode(",\n",$Ao).$Fm))return
false;$Ao=[];$y=0;}$Ao[]=$Y;$y+=strlen($Y)+2;}return
queries($ck.implode(",\n",$Ao).$Fm);}function
slowQuery($G,$qn){if(min_version('5.7.8','10.1.2')){if($this->conn->flavor=='maria')return"SET STATEMENT max_statement_time=$qn FOR $G";elseif(preg_match('~^(SELECT\b)(.+)~is',$G,$A))return"$A[1] /*+ MAX_EXECUTION_TIME(".($qn*1000).") */ $A[2]";}}function
convertColumn($u,array$n){if(preg_match("~binary~",$n["type"]))return"HEX($u)";if($n["type"]=="bit")return"BIN($u + 0)";if($n["type"]=="vector")return($this->conn->flavor=='maria'?"VEC_ToText":"VECTOR_TO_STRING")."($u)";if(preg_match("~geom|point|linestring|polygon~",$n["type"])){$ck=(min_version(8)?"ST_":"");$vm=$ck."SRID($u)";return"CONCAT(IF($vm, CONCAT('SRID=', $vm, ';'), ''), $ck"."AsWKT($u))";}return"";}function
convertSearch($u,array$X,array$n){return($this->convertColumn($u,$n)?:(preg_match('~'.text_type().'~',$n["type"])&&!preg_match("~^utf8~",$n["collation"])&&preg_match('~[\x80-\xFF]~',$X['val'])?"CONVERT($u USING ".charset($this->conn).")":$u));}function
typeName(\stdClass$n){$B=parent::typeName($n);if($B!=""){$Tn=["TINY"=>"tinyint","SHORT"=>"smallint","LONG"=>"int","INT24"=>"mediumint","LONGLONG"=>"bigint","NEWDECIMAL"=>"decimal","VAR_STRING"=>"varchar","STRING"=>"char",];return
idx($Tn,$B,strtolower($B));}$Tn=["decimal","tinyint","smallint","int","float","double",7=>"timestamp","bigint","mediumint","date","time","datetime","year",15=>"varchar","bit",242=>"vector",245=>"json","decimal","enum","set","tinytext","mediumtext","longtext","text","varchar","char","geometry",];$I=idx($Tn,$n->type,"");return($n->charsetnr==63?str_replace(["text","varchar","char"],["blob","varbinary","binary"],$I):$I);}function
quoteBinary($nl){return"X".q(bin2hex($nl));}function
md5($d,array$n){if(is_blob($n)||preg_match('~'.text_type().'~',$n["type"]))return"MD5(".(is_blob($n)||preg_match("~^utf8~",$n["collation"])?$d:"CONVERT($d USING ".charset($this->conn).")").")";}function
warnings(){$H=$this->conn->query("SHOW WARNINGS");if($H&&$H->num_rows){ob_start();print_select_result($H);return
ob_get_clean();}}function
errorLine($G){return(preg_match('~ at line (\d+)$~',$this->conn->error,$A)?(int)$A[1]:0);}function
tableHelp($B,$jg=false){$Yg=($this->conn->flavor=='maria');if(information_schema(DB))return
strtolower(str_replace("_","-",DB)."-".($Yg?"$B-table/":str_replace("_","-",$B)."-table.html"));if(DB=="sys")return($Yg?"sys-schema/":strtolower("sys-".str_replace("_","-",preg_replace('~^x\$~','',$B)).".html"));if(DB=="mysql")return($Yg?"mysql$B-table/":"system-schema.html");}function
partitionsInfo($S){$Ce="FROM information_schema.PARTITIONS WHERE TABLE_SCHEMA = ".q(DB)." AND TABLE_NAME = ".q($S);$H=$this->conn->query("SELECT PARTITION_METHOD, PARTITION_EXPRESSION, PARTITION_ORDINAL_POSITION $Ce ORDER BY PARTITION_ORDINAL_POSITION DESC LIMIT 1");$J=($H?$H->fetch_row():null);if(!$J)return[];$I=[];list($I["partition_by"],$I["partition"],$I["partitions"])=$J;$Dj=get_key_vals("SELECT PARTITION_NAME, PARTITION_DESCRIPTION $Ce AND PARTITION_NAME != '' ORDER BY PARTITION_ORDINAL_POSITION");$I["partition_names"]=array_keys($Dj);$I["partition_values"]=array_values($Dj);return$I;}function
checkConstraints($S){$I=parent::checkConstraints($S);return($this->conn->flavor=='maria'?$I:array_map('stripslashes',$I));}function
hasCStyleEscapes(){static$fb;if($fb===null){$qm=get_val("SHOW VARIABLES LIKE 'sql_mode'",1,$this->conn);$fb=(strpos($qm,'NO_BACKSLASH_ESCAPES')===false);}return$fb;}function
hasEstimatedRows(){return
true;}function
isSystem($k,$L=""){return
information_schema($k,$L)||in_array($k,["mysql","sys"]);}function
lineComment(){return"#|-- ";}function
blockComment(){return'/\*(?!'.($this->conn->flavor=='maria'?'M?':'').'(?:!|\z))';}function
quoteStart(){return"`|".parent::quoteStart();}function
quoteEnd($P){return($P=='`'?'`':parent::quoteEnd($P));}function
engines(){$I=[];foreach(get_rows("SHOW ENGINES")as$J){if(preg_match("~YES|DEFAULT~",$J["Support"]))$I[]=$J["Engine"];}return$I;}function
indexAlgorithms(array$Nm){return(preg_match('~^(MEMORY|NDB)$~',$Nm["Engine"])?["HASH","BTREE"]:[]);}}function
idf_escape($u){return"`".str_replace("`","``",$u)."`";}function
table($u){return
idf_escape($u);}function
get_databases($se){$I=get_session("dbs");if($I===null){$G="SELECT SCHEMA_NAME FROM information_schema.SCHEMATA ORDER BY SCHEMA_NAME";$P=microtime(true);$I=($se?slow_query($G):get_vals($G));if(microtime(true)-$P>0.1){restart_session();set_session("dbs",$I);stop_session();}}return$I;}function
limit($G,$Z,$z,$_i=0,$Gl=" "){return" $G$Z".($z?$Gl."LIMIT $z".($_i?" OFFSET $_i":""):"");}function
limit1($S,$G,$Z,$Gl="\n"){return
limit($G,$Z,1,0,$Gl);}function
db_collation($k,array$Hb){static$I;if($I===null)$I=get_key_vals("SELECT SCHEMA_NAME, DEFAULT_COLLATION_NAME FROM information_schema.SCHEMATA");return$I[$k];}function
logged_user(){return
get_val("SELECT CURRENT_USER()");}function
tables_list(){return
get_key_vals("SELECT TABLE_NAME, TABLE_TYPE FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() ORDER BY TABLE_NAME");}function
count_tables(array$j){$I=[];foreach($j
as$k)$I[$k]=count(get_vals("SHOW TABLES IN ".idf_escape($k)));return$I;}function
table_status($B="",$Yd=false){$I=[];$G="SELECT ENGINE AS Engine, TABLE_NAME AS Name, TABLE_COMMENT AS Comment FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() ".($B!=""?"AND TABLE_NAME = ".q($B):"ORDER BY Name");$L=[];foreach(($Yd?[]:get_rows($G))as$J)$L[$J["Name"]]=$J;$gk=null;foreach(get_rows($Yd?$G:"SHOW TABLE STATUS".($B!=""?" LIKE ".q(addcslashes($B,"%_\\")):""))as$J){$ij=idx($L,$J["Name"]);if($ij){if($J["Comment"]!==$ij["Comment"]&&$J["Comment"]!==$gk)$J["Error"]=$J["Comment"];$gk=$J["Comment"];$J["Comment"]=$ij["Comment"];$J["Engine"]=$ij["Engine"];}if($J["Engine"]=="InnoDB")$J["Comment"]=preg_replace('~(?:(.+); )?InnoDB free: .*~','\1',$J["Comment"]);if(!isset($J["Engine"]))$J["Comment"]="";if($B!="")$J["Name"]=$B;$I[$J["Name"]]=$J;}return$I;}function
is_view(array$T){return$T["Engine"]===null;}function
fk_support(array$T){return
preg_match('~InnoDB|IBMDB2I'.(min_version(5.6)?'|NDB':'').'~i',$T["Engine"]);}function
parse_type($Fe){preg_match('~^([^( ]+)(?:\((.+)\))?( unsigned)?( zerofill)?$~',$Fe,$A);return[$A[1],$A[2],ltrim($A[3].$A[4])];}function
fields($S){$Yg=(connection()->flavor=='maria');$I=[];foreach(get_rows("SELECT * FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ".q($S)." ORDER BY ORDINAL_POSITION")as$J){$n=$J["COLUMN_NAME"];$V=$J["COLUMN_TYPE"];$Ke=$J["GENERATION_EXPRESSION"];$Vd=$J["EXTRA"];preg_match('~^(VIRTUAL|PERSISTENT|STORED)~',$Vd,$Je);list($Sn,$y,$do)=parse_type($V);$l=$J["COLUMN_DEFAULT"];$Dc=false;if($l!=""){$Bk=$Yg;if($Yg)$Dc=!preg_match("~^('(?:[^'\\\\]|\\\\.|'')*'|NULL|[-+]?[\\d.]+)$~s",$l);elseif(preg_match('~text|json~',$Sn)||preg_match('~\bDEFAULT_GENERATED\b~',$Vd)){$l=stripslashes($l);$Bk=preg_match("~^(_\\w+)?('(?:[^'\\\\]|\\\\.|'')*')$~s",$l,$A);if($Bk)$l=$A[2];else$Dc=true;}elseif(preg_match("~^[bx]'[\\da-f]*'$~i",$l))$Dc=true;if($Bk)$l=($l=="NULL"?null:(preg_match("~^'.*'$~s",$l)?stripslashes(idf_unescape($l)):$l));if(preg_match('~binary~',$Sn)&&preg_match("~^(?:0x(\\w*)|x'(\\w*)')$~",$l,$A)){$l=pack("H*",$A[1].idx($A,2));$Dc=false;}}$I[$n]=["field"=>$n,"full_type"=>$V,"type"=>$Sn,"length"=>$y,"unsigned"=>$do,"default"=>($Je?($Yg?$Ke:stripslashes($Ke)):$l),"default_sql"=>(!$Je&&$Dc),"null"=>($J["IS_NULLABLE"]=="YES"),"auto_increment"=>($Vd=="auto_increment"),"on_update"=>(preg_match('~\bon update current_timestamp\b~i',$Vd)?"CURRENT_TIMESTAMP":""),"collation"=>$J["COLLATION_NAME"],"privileges"=>array_flip(explode(",","$J[PRIVILEGES],where,order")),"comment"=>$J["COLUMN_COMMENT"],"primary"=>($J["COLUMN_KEY"]=="PRI"),"generated"=>($Je[1]=="PERSISTENT"?"STORED":$Je[1]),"srid"=>$J["SRS_ID"],];}return$I;}function
indexes($S,$h=null){$I=[];foreach(get_rows("SHOW INDEX FROM ".table($S),$h)as$J){$B=$J["Key_name"];$I[$B]["type"]=($B=="PRIMARY"?"PRIMARY":($J["Index_type"]=="FULLTEXT"?"FULLTEXT":($J["Non_unique"]?(preg_match('~^(SPATIAL|VECTOR)$~',$J["Index_type"])?$J["Index_type"]:"INDEX"):"UNIQUE")));$I[$B]["columns"][]=$J["Column_name"];$I[$B]["lengths"][]=($J["Index_type"]=="SPATIAL"?null:$J["Sub_part"]);$I[$B]["descs"][]=null;$I[$B]["algorithm"]=$J["Index_type"];}return$I;}function
foreign_keys($S){static$Lj='(?:`(?:[^`]|``)+`|"(?:[^"]|"")+")';$I=[];$kc=get_val("SHOW CREATE TABLE ".table($S),1);if($kc){preg_match_all("~CONSTRAINT ($Lj) FOREIGN KEY ?\\(((?:$Lj,? ?)+)\\) REFERENCES ($Lj)(?:\\.($Lj))? \\(((?:$Lj,? ?)+)\\)(?: ON DELETE (".driver()->onActions."))?(?: ON UPDATE (".driver()->onActions."))?~",$kc,$bh,PREG_SET_ORDER);foreach($bh
as$A){preg_match_all("~$Lj~",$A[2],$im);preg_match_all("~$Lj~",$A[5],$fn);$I[idf_unescape($A[1])]=["db"=>idf_unescape($A[4]!=""?$A[3]:$A[4]),"table"=>idf_unescape($A[4]!=""?$A[4]:$A[3]),"source"=>array_map('Adminer\idf_unescape',$im[0]),"target"=>array_map('Adminer\idf_unescape',$fn[0]),"on_delete"=>($A[6]?:"RESTRICT"),"on_update"=>($A[7]?:"RESTRICT"),];}}return$I;}function
view($B){return["select"=>preg_replace('~^(?:[^`]|`[^`]*`)*\s+AS\s+~isU','',get_val("SHOW CREATE VIEW ".table($B),1))];}function
collations(){$I=[];foreach(get_rows("SHOW COLLATION")as$J)$I[$J["Charset"]][]=$J["Collation"];ksort($I);foreach($I
as$x=>$X)sort($I[$x]);return$I;}function
information_schema($k,$L=""){return($k=="information_schema")||(min_version(5.5)&&$k=="performance_schema");}function
error(){return
h(preg_replace('~^You have an error.*syntax to use~U',"Syntax error",connection()->error));}function
create_database($k,$Gb){return
queries("CREATE DATABASE ".idf_escape($k).($Gb?" COLLATE ".q($Gb):""));}function
drop_databases(array$j){$I=apply_queries("DROP DATABASE",$j,'Adminer\idf_escape');restart_session();set_session("dbs",null);return$I;}function
rename_database($B,$Gb){$I=false;if(create_database($B,$Gb)){$U=[];$Fo=[];foreach(tables_list()as$S=>$V){if($V=='VIEW')$Fo[]=$S;else$U[]=$S;}$I=(!$U&&!$Fo)||move_tables($U,$Fo,$B);drop_databases($I?[DB]:[]);}return$I;}function
auto_increment(){$Ma=" PRIMARY KEY";if($_GET["create"]!=""&&$_POST["auto_increment_col"]){foreach(indexes($_GET["create"])as$v){if(in_array($_POST["fields"][$_POST["auto_increment_col"]]["orig"],$v["columns"],true)){$Ma="";break;}if($v["type"]=="PRIMARY")$Ma=" UNIQUE";}}return" AUTO_INCREMENT$Ma";}function
alter_table($S,$B,array$o,array$ue,$f,$xd,$Gb,$La,$Cj){$b=[];foreach($o
as$n){if($n[1]){$l=$n[1][3];if(preg_match('~ GENERATED~',$l)){$n[1][3]=(connection()->flavor=='maria'?"":$n[1][2]);$n[1][2]=$l;}$b[]=($S!=""?($n[0]!=""?"CHANGE ".idf_escape($n[0]):"ADD"):" ")." ".implode($n[1]).($S!=""?$n[2]:"");}else$b[]="DROP ".idf_escape($n[0]);}$b=array_merge($b,$ue);$Q=($f!==null?" COMMENT=".q($f):"").($xd?" ENGINE=".q($xd):"").($Gb?" COLLATE ".q($Gb):"").($La!=""?" AUTO_INCREMENT=$La":"");if($Cj){$Dj=[];if($Cj["partition_by"]=='RANGE'||$Cj["partition_by"]=='LIST'){foreach($Cj["partition_names"]as$x=>$X){$Y=$Cj["partition_values"][$x];$Dj[]="\n  PARTITION ".idf_escape($X)." VALUES ".($Cj["partition_by"]=='RANGE'?"LESS THAN":"IN").($Y!=""?" ($Y)":" MAXVALUE");}}$Q
.="\nPARTITION BY $Cj[partition_by]($Cj[partition])";if($Dj)$Q
.=" (".implode(",",$Dj)."\n)";elseif($Cj["partitions"])$Q
.=" PARTITIONS ".(+$Cj["partitions"]);}elseif($Cj===null)$Q
.="\nREMOVE PARTITIONING";if($S=="")return
queries("CREATE TABLE ".table($B)." (\n".implode(",\n",$b)."\n)$Q");if($S!=$B)$b[]="RENAME TO ".table($B);if($Q)$b[]=ltrim($Q);return($b?queries("ALTER TABLE ".table($S)."\n".implode(",\n",$b)):true);}function
alter_indexes($S,$b){$nb=[];foreach($b
as$X)$nb[]=($X[2]=="DROP"?"\nDROP INDEX ".idf_escape($X[1]):"\nADD $X[0] ".($X[0]=="PRIMARY"?"KEY ":"").($X[1]!=""?idf_escape($X[1])." ":"")."(".implode(", ",$X[2]).")");return
queries("ALTER TABLE ".table($S).implode(",",$nb));}function
truncate_tables(array$U){return
apply_queries("TRUNCATE TABLE",$U);}function
drop_views(array$Fo){return
queries("DROP VIEW ".implode(", ",array_map('Adminer\table',$Fo)));}function
drop_tables(array$U){return
queries("DROP TABLE ".implode(", ",array_map('Adminer\table',$U)));}function
move_tables(array$U,array$Fo,$fn){$Rk=[];foreach($U
as$S)$Rk[]=table($S)." TO ".idf_escape($fn).".".table($S);if(!$Rk||queries("RENAME TABLE ".implode(", ",$Rk))){$Hc=[];foreach($Fo
as$S)$Hc[table($S)]=view($S);connection()->select_db($fn);$k=idf_escape(DB);foreach($Hc
as$B=>$Eo){if(!queries("CREATE VIEW $B AS ".str_replace(" $k."," ",$Eo["select"]))||!queries("DROP VIEW $k.$B"))return
false;}return
true;}return
false;}function
copy_tables(array$U,array$Fo,$fn){queries("SET sql_mode = 'NO_AUTO_VALUE_ON_ZERO'");foreach($U
as$S){$B=($fn==DB?table("copy_$S"):idf_escape($fn).".".table($S));if(($_POST["overwrite"]&&!queries("\nDROP TABLE IF EXISTS $B"))||!queries("CREATE TABLE $B LIKE ".table($S))||!queries("INSERT INTO $B SELECT * FROM ".table($S)))return
false;foreach(get_rows("SHOW TRIGGERS LIKE ".q(addcslashes($S,"%_\\")))as$J){$In=$J["Trigger"];list($Hd,$vi)=trigger_event($J);if(!queries("CREATE TRIGGER ".($fn==DB?idf_escape("copy_$In"):idf_escape($fn).".".idf_escape($In))." $J[Timing] $Hd".($vi!=""?" $vi":"")." ON $B FOR EACH ROW\n$J[Statement];"))return
false;}}foreach($Fo
as$S){$B=($fn==DB?table("copy_$S"):idf_escape($fn).".".table($S));$Eo=view($S);if(($_POST["overwrite"]&&!queries("DROP VIEW IF EXISTS $B"))||!queries("CREATE VIEW $B AS $Eo[select]"))return
false;}return
true;}function
trigger_event(array$J){$Jd=explode(",",$J["Event"]);$I=[];foreach(["DELETE","INSERT","UPDATE"]as$Hd){if(in_array($Hd,$Jd))$I[]=$Hd;}$I=implode(" OR ",$I);if(in_array("UPDATE",$Jd)&&min_version('','12.0.1')&&preg_match('~\s(?:BEFORE|AFTER)\s+(.+?)\s+ON\s~is',get_val("SHOW CREATE TRIGGER ".idf_escape($J["Trigger"]),2),$A)&&preg_match('~\bOF\s+(.+)~is',$A[1],$vi))return["$I OF",$vi[1]];return[$I,""];}function
trigger($B,$S){if($B=="")return[];$K=get_rows("SHOW TRIGGERS WHERE `Trigger` = ".q($B));$I=reset($K);if($I)list($I["Event"],$I["Of"])=trigger_event($I);return($I?:[]);}function
triggers($S){$I=[];foreach(get_rows("SHOW TRIGGERS LIKE ".q(addcslashes($S,"%_\\")))as$J){list($Hd)=trigger_event($J);$I[$J["Trigger"]]=[$J["Timing"],$Hd];}return$I;}function
trigger_options(){return["Timing"=>["BEFORE","AFTER"],"Event"=>(min_version('','12.0.1')?["INSERT","UPDATE","UPDATE OF","DELETE","INSERT OR UPDATE","INSERT OR UPDATE OF","DELETE OR INSERT","DELETE OR UPDATE","DELETE OR UPDATE OF","DELETE OR INSERT OR UPDATE","DELETE OR INSERT OR UPDATE OF",]:["INSERT","UPDATE","DELETE"]),"Type"=>["FOR EACH ROW"],];}function
routine($B,$V){$K=get_rows("SELECT PARAMETER_NAME, DTD_IDENTIFIER, PARAMETER_MODE, COLLATION_NAME".(support("routine_default")?", PARAMETER_DEFAULT":"")."
FROM information_schema.PARAMETERS
WHERE SPECIFIC_SCHEMA = DATABASE() AND ROUTINE_TYPE = '$V' AND SPECIFIC_NAME = ".q($B)."
ORDER BY ORDINAL_POSITION");$o=[];foreach($K
as$J){$Fe=$J["DTD_IDENTIFIER"];list($Sn,$y,$do)=parse_type($Fe);$o[]=["field"=>$J["PARAMETER_NAME"],"type"=>$Sn,"length"=>$y,"unsigned"=>$do,"null"=>true,"full_type"=>$Fe,"inout"=>($V=="FUNCTION"?"":$J["PARAMETER_MODE"]),"collation"=>$J["COLLATION_NAME"],"default"=>$J["PARAMETER_DEFAULT"],];}$I=connection()->query("SELECT
	ROUTINE_COMMENT comment,
	ROUTINE_DEFINITION definition,
	LOWER(EXTERNAL_LANGUAGE) language,
	IF(DEFINER = CURRENT_USER(), '', DEFINER) definer,
	IF(IS_DETERMINISTIC = 'YES', 'DETERMINISTIC', 'NOT DETERMINISTIC') is_deterministic,
	SQL_DATA_ACCESS data_access,
	CONCAT('SQL SECURITY ', SECURITY_TYPE) security
FROM information_schema.ROUTINES
WHERE ROUTINE_SCHEMA = DATABASE() AND ROUTINE_TYPE = '$V' AND ROUTINE_NAME = ".q($B))->fetch_assoc();if(!$I)return[];if($I['language']!='javascript'&&preg_match('~^[^\'"]+(?=[\'"])~',$I['definition'],$A)){$i=get_val("SHOW CREATE $V ".idf_escape($B),2);$F=strpos($i,"\n$A[0]");if($F)$I['definition']=substr($i,$F+1);}$I['options']=["DEFINER"=>$I['definer'],"DETERMINISTIC"=>$I['is_deterministic'],"SQL_DATA_ACCESS"=>$I['data_access'],"SQL_SECURITY"=>$I['security'],"COMMENT"=>$I['comment'],];if($o&&$o[0]['field']=='')$I['returns']=array_shift($o);$I['fields']=$o;return$I;}function
routines(){return
get_rows("SELECT SPECIFIC_NAME, ROUTINE_NAME, ROUTINE_TYPE, DTD_IDENTIFIER FROM information_schema.ROUTINES WHERE ROUTINE_SCHEMA = DATABASE()");}function
routine_languages(){return(min_version(9,99)?["sql"=>"sql","javascript"=>"js"]:[]);}function
routine_options($el){return["DEFINER"=>[],"DETERMINISTIC"=>["NOT DETERMINISTIC","DETERMINISTIC"],"SQL_DATA_ACCESS"=>["CONTAINS SQL","NO SQL","READS SQL DATA","MODIFIES SQL DATA"],"SQL_SECURITY"=>["SQL SECURITY DEFINER","SQL SECURITY INVOKER"],"COMMENT"=>[],];}function
routine_id($B,array$J){return
idf_escape($B);}function
last_id($H){return
get_val("SELECT LAST_INSERT_ID()");}function
explain(Db$g,$G){return$g->query("EXPLAIN ".(min_version(5.7)?"":"PARTITIONS ").$G);}function
found_rows(array$T,array$Z){return($Z||$T["Engine"]!="InnoDB"?null:$T["Rows"]);}function
create_sql($S,$La,$Dm){$I=get_val("SHOW CREATE TABLE ".table($S),1);$I=preg_replace('~(?<=^CREATE TABLE )`(?:[^`]|``)+`~',addcslashes(table($S),'\\$'),$I);if(!$La)$I=preg_replace('~(\n\)[^\n]*?) AUTO_INCREMENT=\d+~','\1',$I);return$I;}function
truncate_sql($S){return"TRUNCATE ".table($S);}function
use_sql($wc,$Dm=""){$B=idf_escape($wc);$I="";if(preg_match('~CREATE~',$Dm)&&($i=get_val("SHOW CREATE DATABASE $B",1))){set_utf8mb4($i);if($Dm=="DROP+CREATE")$I="DROP DATABASE IF EXISTS $B;\n";$I
.="$i;\n";}return$I."USE $B";}function
trigger_sql($S){$I="";foreach(get_rows("SHOW TRIGGERS LIKE ".q(addcslashes($S,"%_\\")),null,"-- ")as$J){list($J["Event"],$J["Of"])=trigger_event($J);$I
.="\n".create_trigger(" ON ".table($J["Table"]),$J+["Type"=>"FOR EACH ROW"]).";\n";}return$I;}function
show_variables(){return
get_rows("SHOW VARIABLES");}function
show_status(){return
get_rows("SHOW STATUS");}function
process_list(){return
get_rows("SHOW FULL PROCESSLIST");}function
convert_field(array$n){return
driver()->convertColumn(idf_escape($n["field"]),$n);}function
unconvert_field(array$n,$I){if(preg_match("~binary~",$n["type"]))$I="UNHEX($I)";if($n["type"]=="bit")$I="CONVERT(b$I, UNSIGNED)";if($n["type"]=="vector")$I=(connection()->flavor=='maria'?"VEC_FromText":"STRING_TO_VECTOR")."($I)";if(preg_match("~geom|point|linestring|polygon~",$n["type"])){$vm=+$n["srid"];if(preg_match("~^'SRID=(\\d+);(.*)~is",$I,$A)){$vm=$A[1];$I="'$A[2]";}$I=(min_version(8)?"ST_":"")."GeomFromText($I, $vm)";}return$I;}function
support($Zd){return
preg_match('~^(comment|columns|copy|database|drop_col|dump|event|indexes|kill|privileges|move_col|procedure|processlist|routine|sql|status|table|trigger|variables|view'.(min_version(8)?'|descidx':'').(min_version('8.0.16','10.2.1')?'|check':'').(min_version(8,99)?'|fast_status':'').(min_version(99,'11.8')?'|routine_default':'').')$~',$Zd);}function
kill_process($t){return
queries("KILL ".number($t));}function
max_connections(){return
get_val("SELECT @@max_connections");}function
types($Ud=false){return[];}function
type_values($t){return"";}function
type_definition($t){return["kind"=>"","definition"=>""];}function
schemas(){return[];}function
get_schema(){return"";}function
set_schema($L,$h=null){return
true;}function
schema_comment($L){return"";}function
set_schema_comment($L,$f){return
true;}}define('Adminer\JUSH',Driver::$jush);define('Adminer\SERVER',"".$_GET[DRIVER]);define('Adminer\DB',"$_GET[db]");define('Adminer\ME',preg_replace('~\?.*~','',relative_uri()).'?'.(sid()?SID.'&':'').($_GET["ext"]?"ext=".url_escape($_GET["ext"]).'&':'').(isset($_GET[DRIVER])?DRIVER."=".url_escape(SERVER).'&':'').(isset($_GET["username"])?"username=".url_escape($_GET["username"]).'&':'').(isset($_GET["db"])?'db='.url_escape(DB).'&'.(isset($_GET["ns"])?"ns=".url_escape($_GET["ns"])."&":""):''));if(isset($_GET["manifest"])){header("Content-Type: application/manifest+json; charset=utf-8");header("Cache-Control: no-cache");echo
json_encode(adminer()->manifest(),JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE);exit;}function
page_header($sn,$m="",$bb=[],$tn="",$ni=false,$Zc=""){if($ni){header("HTTP/1.1 404 Not Found");$m=($m?:'Not found.');}page_headers();if(is_ajax()&&$m){page_messages($m);exit;}if(!ob_get_level())ob_start('ob_gzhandler',4096);$un=$sn.($tn!=""?": $tn":"");$vn=strip_tags($un.(SERVER!=""&&SERVER!="localhost"?h(" - ".SERVER):"")." - ".adminer()->name());echo'<!DOCTYPE html>
<html lang=\'en\' dir=\'ltr\' class=\'ltr nojs\'>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<meta name="robots" content="noindex">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>',$vn,'</title>
<link rel="stylesheet" href="',h(preg_replace("~\\?.*~","",ME)."?file=default.css&version=6.3.5+86b3a5ff"),'">
';$oc=adminer()->css();if(is_int(key($oc)))$oc=array_fill_keys($oc,'light');$bf=in_array('light',$oc)||in_array('',$oc);$Ye=in_array('dark',$oc)||in_array('',$oc);$sc=($bf?($Ye?null:false):($Ye?:null));$qh=" media='(prefers-color-scheme: dark)'";if($sc!==false)echo"<link rel='stylesheet'".($sc?"":$qh)." href='".h(preg_replace("~\\?.*~","",ME)."?file=dark.css&version=6.3.5+86b3a5ff")."'>\n";echo"<meta name='color-scheme' content='".($sc===null?"light dark":($sc?"dark":"light"))."'>\n",script_src(preg_replace("~\\?.*~","",ME)."?file=functions.js&version=6.3.5+86b3a5ff");if(adminer()->head($sc))echo"<link rel='icon' href='data:image/gif;base64,"."R0lGODlhEAAQAJEAAAQCBPz+/PwCBAROZCH5BAEAAAAALAAAAAAQABAAAAI2hI+pGO1rmghihiUdvUBnZ3XBQA7f05mOak1RWXrNq5nQWHMKvuoJ37BhVEEfYxQzHjWQ5qIAADs='>\n","<link rel='apple-touch-icon' href='".h(preg_replace("~\\?.*~","",ME)."?file=logo.svg&version=6.3.5+86b3a5ff")."'>\n";if(adminer()->manifest())echo"<link rel='manifest' href='".h(preg_replace('~\?.*~','',ME)."?manifest=")."' crossorigin='use-credentials'>\n";foreach($oc
as$ko=>$Gh){$c=($Gh=='dark'&&!$sc?$qh:($Gh=='light'&&$Ye?" media='(prefers-color-scheme: light)'":""));echo"<link rel='stylesheet'$c href='".h($ko)."'>\n";}echo"\n<body class='";adminer()->bodyClass();echo"'>\n",script((isset($_COOKIE["adminer_version"])||!adminer()->verifyVersion()?"":"onload = partial(verifyVersion, '".VERSION."');\n")."
const offlineMessage = '".js_escape('You are offline.')."';
const numberFormat = '".js_escape('#,##0')."';
const numberDigits = '".js_escape('0123456789')."';
const urlSeparators = '".js_escape(ini_get("arg_separator.input"))."';"),"<div id='help' class='jush-".JUSH." jsonly hidden'".on('mouseover','helpKeep').on('mouseout','helpMouseout')."></div>\n",($bb!==null?"<div aria-owns='breadcrumb jump-form'></div>\n":""),"<div id='content' role='main'>\n","<span id='menuopen' class='jsonly'".on('click','menuToggle')."><button title='".'Menu'."' class='icon icon-move' aria-expanded='false'></button></span>\n";if($bb!==null){$ng=(class_exists('Adminer\Db')&&connection());$_=substr(preg_replace('~\b(username|db|ns)=[^&]*&~','',ME),0,-1);echo'<p id="breadcrumb" role="navigation">'.($ng?jump_input():'').'<a href="'.h($_?:".").'">'.get_driver(DRIVER).'</a> » ';$_=substr(preg_replace('~&(db|ns)=[^&]*~','',ME),0,-1);$N=adminer()->serverName(SERVER);$N=($N!=""?$N:'Server');if($bb===false)echo"$N\n";else{echo"<a href='".h($_.(DB!=""&&support("single_db")?"&db=":""))."' accesskey='1' title='Alt+Shift+1'>$N</a> » ";$xl="";if(is_string($bb)){$xl=$bb;$bb=[];}if($_GET["ns"]!=""||(DB!=""&&is_array($bb))){$yc="$_&db=".url_escape(DB).(support("scheme")?"&ns=":"").(support("single_table")?"&select=":"");echo'<a href="'.h($yc.($_GET["ns"]==""?$xl:"")).'">'.h(DB).'</a> » ';}if(is_array($bb)){if($_GET["ns"]!="")echo'<a href="'.h(substr(ME,0,-1).$xl).'">'.h($_GET["ns"]).'</a> » ';foreach($bb
as$x=>$X){$Kc=(is_array($X)?$X[1]:h($X));if($Kc!="")echo"<a href='".h(ME."$x=").url_escape(is_array($X)?$X[0]:$X)."'>$Kc</a> » ";}}echo"$sn\n";}if($ng){echo"<form id='jump-form'>\n";hidden_fields_get();echo(DB!=""?input_hidden("db",DB):""),(isset($_GET["ns"])?input_hidden("ns",$_GET["ns"]):""),"</form>\n",script("jumpSetup();");}}echo"<h2 id='title'>$un$Zc</h2>\n","<div id='ajaxstatus' role='status' class='jsonly'></div>\n";restart_session();page_messages($m);adminer()->serviceWorker();$j=&get_session("dbs");if(DB!=""&&$j&&!in_array(DB,$j,true))$j=null;stop_session();define('Adminer\PAGE_HEADER',1);ob_flush();flush();if($ni){page_footer($ni===true?"":$ni);exit;}}function
service_worker(){$Nk=has_passwords();$Db=($Nk?"navigator.serviceWorker.register('".js_escape(preg_replace('~\?.*~','',ME)."?file=worker.js&version=6.3.5+86b3a5ff")."', {scope: location.pathname}).catch(() => {});":"navigator.serviceWorker.getRegistration().then(registration => registration && registration.unregister());
	caches.keys().then(keys => keys.forEach(key => key.startsWith('adminer-') && caches.delete(key)));");echo
script("if (navigator.serviceWorker) {\n\t$Db\n}");}function
has_passwords(){foreach((array)$_SESSION["pwds"]as$Ul){foreach($Ul
as$uo){foreach($uo
as$E){if($E!==null)return
true;}}}return
false;}function
page_headers(){header("Content-Type: text/html; charset=utf-8");header("Cache-Control: no-cache");header("X-Frame-Options: deny");header("X-XSS-Protection: 0");header("X-Content-Type-Options: nosniff");header("Referrer-Policy: origin-when-cross-origin");foreach(adminer()->csp(csp())as$nc){$gf=[];foreach($nc
as$x=>$X)$gf[]="$x $X";header("Content-Security-Policy: ".implode("; ",$gf));}adminer()->headers();}function
csp(){return[["script-src"=>"'self' 'unsafe-inline' 'nonce-".get_nonce()."' 'strict-dynamic'","connect-src"=>"'self' https://www.adminer.org","frame-src"=>"https://www.adminer.org","object-src"=>"'none'","base-uri"=>"'none'","form-action"=>"'self'",],];}function
design_checksums(){$qo=[];foreach(array_keys(adminer()->css())as$ko)$qo[preg_replace('~\?.*~','',$ko)]=true;$I=[];foreach(["adminer.css","adminer-dark.css"]as$p){if($qo[$p]&&file_exists($p)){preg_match('~^/\* Adminer design ([-\w]+) \*/~',file_get_contents($p),$A);$I[$p]=[(string)$A[1],Plugins::checksum($p)];}}return$I;}function
official_design_checksums(){return['adminer-dark/adminer-dark.css'=>'a26bcd7b','brade/adminer.css'=>'be4161f0','bueltge/adminer.css'=>'1a8f00b4','cpanel/adminer.css'=>'59ce604e','dracula/adminer-dark.css'=>'cfaf61dd','esterka/adminer.css'=>'1f805f36','flat/adminer.css'=>'49a61af9','galkaev/adminer-dark.css'=>'16c46f94','haeckel/adminer.css'=>'147a3565','hever/adminer.css'=>'c9d1d11c','konya/adminer.css'=>'2b409696','lavender-light/adminer.css'=>'bf03f5d7','lucas-sandery/adminer.css'=>'6596353','mancave/adminer-dark.css'=>'d9169f12','mvt/adminer.css'=>'ebd3afdc','nette/adminer.css'=>'a8babfc5','ng9/adminer.css'=>'488583cf','nicu/adminer.css'=>'bded6cdf','pappu687/adminer.css'=>'b58d128c','paranoiq/adminer.css'=>'64d27e5','pepa-linha/adminer.css'=>'baf25f0','pokorny/adminer.css'=>'ee9eea6d','price/adminer.css'=>'81be9a85','rmsoft/adminer.css'=>'6cd4a237','rmsoft_blue-dark/adminer.css'=>'32102a8','rmsoft_blue/adminer.css'=>'7d8d5b18','win98/adminer.css'=>'d20077a7',];}function
version_iframe(){return(isset($_COOKIE["adminer_version"])||!adminer()->verifyVersion()?"":"<noscript><iframe sandbox src='https://www.adminer.org/version/?current=".VERSION."&amp;noscript=1'></iframe></noscript>");}function
next_release(){$ki=(int)$_COOKIE["adminer_next"];if($ki<=0)return"";$Eh=max(0,floor(($ki-time())/60));$jc=($Eh>=48*60?floor($Eh/24/60)." d":($Eh>=60?floor($Eh/60)." h":"$Eh min"));$sn='Security release'.": ".gmdate("Y-m-d H:i",$ki)." UTC";return" <a href='https://www.adminer.org/#download'".target_blank()." id='next-release' title='$sn'>⏳ $jc</a>";}function
get_nonce(){static$mi;if(!$mi)$mi=base64_encode(rand_string());return$mi;}function
page_messages($m){$jo=preg_replace('~^[^?]*~','',$_SERVER["REQUEST_URI"]);$xh=idx($_SESSION["messages"],$jo);if($xh){echo"<div class='message'>".implode("</div>\n<div class='message'>",$xh)."</div>".script("messagesPrint();");unset($_SESSION["messages"][$jo]);}if($m)echo"<div class='error'>$m</div>\n";if(adminer()->error)echo"<div class='error'>".adminer()->error."</div>\n";}function
page_footer($Fh=""){echo"</div>\n\n<div id='foot' class='foot'>\n<div id='menu' role='navigation' aria-label='".'Menu'."'>\n";adminer()->navigation($Fh);echo"</div>\n";if($Fh!="auth")echo'<form method="post">
<p class="logout">
<span title="Username">',h($_GET["username"])."\n",'</span>
<input type=\'submit\' name=\'logout\' value=\'Logout\' id=\'logout\'>
',adminer()->donation()."\n",input_token(),'</form>
';echo"</div>\n\n",script("setupSubmitHighlight(document);");}function
int32($Ph){while($Ph>=2147483648)$Ph-=4294967296;while($Ph<=-2147483649)$Ph+=4294967296;return(int)$Ph;}function
long2str(array$vo,$Ho){$nl='';foreach($vo
as$X)$nl
.=pack('V',$X);if($Ho)return
substr($nl,0,end($vo));return$nl;}function
str2long($nl,$Ho){$vo=array_values(unpack('V*',str_pad($nl,4*ceil(strlen($nl)/4),"\0")));if($Ho)$vo[]=strlen($nl);return$vo;}function
xxtea_mx($To,$So,$Gm,$pg){return
int32((($To>>5&0x7FFFFFF)^$So<<2)+(($So>>3&0x1FFFFFFF)^$To<<4))^int32(($Gm^$So)+($pg^$To));}function
encrypt_string($Am,$x){if($Am=="")return"";$x=array_values(unpack("V*",pack("H*",md5($x))));$vo=str2long($Am,true);$Ph=count($vo)-1;$To=$vo[$Ph];$So=$vo[0];$sk=floor(6+52/($Ph+1));$Gm=0;while($sk-->0){$Gm=int32($Gm+0x9E3779B9);$kd=$Gm>>2&3;for($pj=0;$pj<$Ph;$pj++){$So=$vo[$pj+1];$Oh=xxtea_mx($To,$So,$Gm,$x[$pj&3^$kd]);$To=int32($vo[$pj]+$Oh);$vo[$pj]=$To;}$So=$vo[0];$Oh=xxtea_mx($To,$So,$Gm,$x[$pj&3^$kd]);$To=int32($vo[$Ph]+$Oh);$vo[$Ph]=$To;}return
long2str($vo,false);}function
decrypt_string($Am,$x){if($Am=="")return"";if(!$x)return
false;$x=array_values(unpack("V*",pack("H*",md5($x))));$vo=str2long($Am,false);$Ph=count($vo)-1;$To=$vo[$Ph];$So=$vo[0];$sk=floor(6+52/($Ph+1));$Gm=int32($sk*0x9E3779B9);while($Gm){$kd=$Gm>>2&3;for($pj=$Ph;$pj>0;$pj--){$To=$vo[$pj-1];$Oh=xxtea_mx($To,$So,$Gm,$x[$pj&3^$kd]);$So=int32($vo[$pj]-$Oh);$vo[$pj]=$So;}$To=$vo[$Ph];$Oh=xxtea_mx($To,$So,$Gm,$x[$pj&3^$kd]);$So=int32($vo[0]-$Oh);$vo[0]=$So;$Gm=int32($Gm-0x9E3779B9);}return
long2str($vo,true);}$Oj=[];if($_COOKIE["adminer_permanent"]){foreach(explode(" ",$_COOKIE["adminer_permanent"])as$X){list($x)=explode(":",$X);$Oj[$x]=$X;}}function
add_invalid_login(){$Ta=get_temp_dir()."/adminer-invalid";foreach(glob("$Ta*")?:[$Ta]as$p){$_e=file_open_lock($p);if($_e)break;}if(!$_e)$_e=file_open_lock("$Ta-".rand_string());if(!$_e)return;$bg=json_decode(stream_get_contents($_e),true);$pn=time();if($bg){foreach($bg
as$cg=>$X){if($X[0]<$pn)unset($bg[$cg]);}}$Zf=&$bg[adminer()->bruteForceKey()];if(!$Zf)$Zf=[$pn+30*60,0];$Zf[1]++;file_write_unlock($_e,json_encode($bg));}function
check_invalid_login(array&$Oj){$bg=[];foreach(glob(get_temp_dir()."/adminer-invalid*")as$p){$_e=file_open_lock($p);if($_e){$bg=json_decode(stream_get_contents($_e),true);file_unlock($_e);break;}}$x=adminer()->bruteForceKey();$Zf=idx($bg,$x,[]);$li=($Zf[1]>29?$Zf[0]-time():0);if($li>0){$m=lang_format(['Too many unsuccessful logins, try again in %d minute.','Too many unsuccessful logins, try again in %d minutes.'],ceil($li/60));if($_SERVER["HTTP_X_FORWARDED_FOR"]!=""&&$x==$_SERVER["REMOTE_ADDR"])$m
.='<br>'.sprintf('Use the %s <a%s>plugin</a> if Adminer runs behind a reverse proxy.','<b>login-reverse-proxy</b>'," href='https://www.adminer.org/plugins/?version=".VERSION."'".target_blank());auth_error($m,$Oj,false);}}function
password_required(){static$I;if($I===null){$I=(bool)get_session("password_required");if(!$I){$mc=adminer()->credentials();$I=!is_object(Driver::connect($mc[0],$mc[1],""));if($I)set_session("password_required",true);}}return$I;}function
require_password_link($E){$Kh="<a href='https://www.adminer.org/password/'".target_blank().">".'More options'."</a>";if(!function_exists('password_hash'))return" $Kh";$Rj=($E!==null?$E:base64_encode(substr(hex2bin(rand_string()),0,12)));$ff=password_hash($Rj,PASSWORD_DEFAULT);$p="adminer-plugins.php";$Od=file_exists("adminer-plugins.php");if($Od)$Xf=($E!==null?sprintf('Add this line to %s to require the entered password:',"<b>$p</b>"):sprintf('Add this line to %s to require the password %s:',"<b>$p</b>","<b>$Rj</b>"));else{$p="<button name='password_less' value='".h($ff)."' class='link'>$p</button>";$Xf=($E!==null?sprintf('Save %s next to Adminer to require the entered password:',$p):sprintf('Save %s next to Adminer to require the password %s:',$p,"<b>$Rj</b>"));}$Pg="\t<a>new</a> Adminer\\Password(<span class='jush-apo'>'".h($ff)."'</span>),";$I="<p>$Xf
<pre><code class='jush'>".($Od?$Pg:"&lt;?php\n<a>return</a> <a>array</a>(\n$Pg\n);")."</code></pre>
<p>$Kh
";return" <a href='#password-less' class='toggle'>".'Require a password.'."</a>
<div id='password-less' class='hidden'>".($Od?$I:"<form method='post'>\n".$I.input_token()."</form>")."</div>";}if(preg_match('~^[-\w$./]+$~',$_POST["password_less"])&&verify_token()){header("Content-Type: application/octet-stream");header("Content-Disposition: attachment; filename=adminer-plugins.php");echo"<?php\nreturn array(\n\tnew Adminer\\Password('$_POST[password_less]'),\n);\n";exit;}$Ka=$_POST["auth"];if($Ka&&(!adminer()->verifyLoginToken()||verify_token())){session_regenerate_id();$Co=$Ka["driver"];$N=$Ka["server"];$W=$Ka["username"];$E=(string)$Ka["password"];$k=$Ka["db"];set_password($Co,$N,$W,$E);$_SESSION["db"][$Co][$N][$W][$k]=true;if($Ka["permanent"]){$x=implode("-",array_map('base64_encode',[$Co,$N,$W,$k]));$kk=adminer()->permanentLogin(true);$Oj[$x]="$x:".base64_encode($kk?encrypt_string($E,$kk):"");cookie("adminer_permanent",implode(" ",$Oj));}if(!array_diff(array_keys($_POST),["auth","token"])||$Co!=DRIVER||$N!=SERVER||$W!==$_GET["username"]||$k!=DB)redirect(auth_url($Co,$N,$W,$k));}elseif($_POST["logout"]&&(!$_SESSION["token"]||verify_token())){Driver::disconnect();foreach(["pwds","db","dbs","queries"]as$x)set_session($x,null);unset_permanent($Oj);redirect(substr(preg_replace('~\b(username|db|ns)=[^&]*&~','',ME),0,-1),'Logout successful.'.' '.sprintf('Thanks for using Adminer. Consider <a%s>donating</a>.'," href='https://www.adminer.org/donation/'".target_blank()));}elseif($Oj&&!$_SESSION["pwds"]){session_regenerate_id();$kk=adminer()->permanentLogin();foreach($Oj
as$x=>$X){list(,$zb)=explode(":",$X);list($Co,$N,$W,$k)=array_map('base64_decode',explode("-",$x));set_password($Co,$N,$W,decrypt_string(base64_decode($zb),$kk));$_SESSION["db"][$Co][$N][$W][$k]=true;}}function
unset_permanent(array&$Oj){foreach($Oj
as$x=>$X){list($Co,$N,$W,$k)=array_map('base64_decode',explode("-",$x));if($Co==DRIVER&&$N==SERVER&&$W==$_GET["username"]&&$k==DB)unset($Oj[$x]);}cookie("adminer_permanent",implode(" ",$Oj));}function
auth_error($m,array&$Oj,$ag=true){$Vl=session_name();if(isset($_GET["username"])){header("HTTP/1.1 403 Forbidden");if(($_COOKIE[$Vl]||$_GET[$Vl])&&!$_SESSION["token"])$m='Session expired. Please log in again.';elseif($ag&&($E=get_password())!==null){restart_session();add_invalid_login();if($E===false)$m
.=($m?'<br>':'').sprintf('Master password expired. <a href="https://www.adminer.org/en/extension/"%s>Implement</a> the %s method to make it permanent.',target_blank(),'<code>permanentLogin()</code>');set_password(DRIVER,SERVER,$_GET["username"],null);unset_permanent($Oj);}}if(!$_COOKIE[$Vl]&&$_GET[$Vl]&&ini_bool("session.use_only_cookies"))$m='Session support must be enabled.';$uj=session_get_cookie_params();cookie("adminer_key",($_COOKIE["adminer_key"]?:rand_string()),$uj["lifetime"]);if(!is_string($_SESSION["token"]))$_SESSION["token"]=rand_string();page_header('Login',$m,null);echo"<form method='post'>\n","<div>";if($_SERVER["HTTP_SEC_FETCH_SITE"]=="same-origin"&&hidden_fields($_POST,["auth","token"]))echo"<p class='message'>".'The action will be performed after successful login with the same credentials.'."\n";echo
input_token(),"</div>\n";adminer()->loginForm();echo"</form>\n";page_footer("auth");exit;}if(isset($_GET["username"])&&!class_exists('Adminer\Db')){unset($_SESSION["pwds"][DRIVER]);unset_permanent($Oj);page_header('No extension',sprintf('None of the supported PHP extensions (%s) are available.',implode(", ",Driver::$extensions)),false);page_footer("auth");exit;}$g='';if(isset($_GET["username"])&&is_string(get_password())){check_invalid_login($Oj);$mc=adminer()->credentials();$g=Driver::connect($mc[0],$mc[1],$mc[2]);if(is_object($g)){Db::$instance=$g;Driver::$instance=new
Driver($g);if($g->flavor)save_settings(["vendor-".DRIVER."-".SERVER=>get_driver(DRIVER)]);}}$Wg=null;if(!is_object($g)||($Wg=adminer()->login($_GET["username"],get_password()))!==true){$m=(is_string($g)?nl_br(h($g)):(is_string($Wg)?$Wg:'Invalid credentials.')).(preg_match('~^ | $~',get_password())?'<br>'.'There is a space in the entered password, which might be the cause.':'');auth_error($m,$Oj);}if($_POST["logout"]&&$_SESSION["token"]&&!verify_token()){page_header('Logout','Invalid CSRF token. Submit the form again.');page_footer("db");exit;}if(!is_string($_SESSION["token"]))$_SESSION["token"]=rand_string();stop_session(true);$m='';if($_POST){if(!verify_token()){header("HTTP/1.1 403 Forbidden");$m='Invalid CSRF token. Submit the form again.'.' '.'If you did not send this request from Adminer, close this page.';}}elseif($_SERVER["REQUEST_METHOD"]=="POST"){header("HTTP/1.1 413 Content Too Large");$m=sprintf('The POST data is too large. Reduce the data or increase the %s configuration directive.',"<b>post_max_size</b>");if(isset($_GET["sql"]))$m
.=' '.'You can upload a large SQL file via FTP and import it from the server.';}function
print_select_result($H,$h=null,array$bj=[],&$z=0,&$ld=false){$Rg=[];$w=[];$e=[];$U=[];$hk=[];$pd=[];$Tn=[];$I=[];$Hh=$ld;$ld=false;for($s=0;(!$z||$s<$z)&&is_array($J=$H->fetch_row());$s++){if(!$s){echo"<div class='scrollable'>\n","<table class='nowrap odds'".($Hh?on('click','tableClick').on('dblclick','tableClick').on('keydown','editingKeydown'):"").">\n","<thead><tr>";for($lg=0;$lg<count($J);$lg++){$n=$H->fetch_field();$B=$n->name;$S=(isset($n->table)?$n->table:"");$aj=(isset($n->orgtable)?$n->orgtable:"");$Zi=(isset($n->orgname)?$n->orgname:$B);$Sn=driver()->typeName($n);if($bj&&JUSH=="sql")$Rg[$lg]=($B=="table"?"table=":($B=="possible_keys"?"indexes=":null));elseif($aj!=""){$ua=($S!=""?$S:$aj);if($S!="")$I[$S]=$aj;if(!isset($w[$ua])){if(!isset($hk[$aj])){$hk[$aj]=[];foreach(indexes($aj,$h)as$v){if($v["type"]=="PRIMARY"){$hk[$aj]=array_flip($v["columns"]);break;}}}$U[$ua]=$aj;$w[$ua]=$hk[$aj];$e[$ua]=$hk[$aj];}if(isset($e[$ua][$Zi])){unset($e[$ua][$Zi]);$w[$ua][$Zi]=$lg;$Rg[$lg]=$ua;}elseif($Hh&&isset($n->orgname)&&$n->db==DB&&!is_blob(["type"=>$Sn]))$pd[$lg]=[$ua,$Zi,preg_match('~text|json|lob~',$Sn)];}$Tn[$lg]=$Sn;echo"<th title='".h(trim(($aj!=""?"$aj.$Zi":($n->name!=$Zi?$Zi:""))." ".$Sn))."'>".h($B).($bj?doc_link(['sql'=>"explain-output.html#explain_".strtolower($B),'mariadb'=>"explain/#the-columns-in-explain-select",]):"");}foreach($pd
as$lg=>$kb){if($e[$kb[0]])unset($pd[$lg]);}echo"<tbody>\n";}$zf=[];foreach($w
as$ua=>$v){if($v&&!$e[$ua]){$u="";foreach($v
as$Eb=>$lg){if($J[$lg]===null){$u=null;break;}$u
.="&where[".url_escape(bracket_escape($Eb))."]=".url_escape($J[$lg]);}$zf[$ua]=$u;}}echo"<tr>";foreach($J
as$x=>$X){$_="";if(isset($Rg[$x])){if($bj&&JUSH=="sql"){$S=$J[array_search("table=",$Rg)];$_=ME.$Rg[$x].url_escape($bj[$S]!=""?$bj[$S]:$S);}elseif(idx($zf,$Rg[$x])!==null)$_=ME."edit=".url_escape($U[$Rg[$x]]).$zf[$Rg[$x]];}$tf=select_value($X,$_,['type'=>(preg_match('~binary~',$Tn[$x])?'blob':$Tn[$x])],null);$c="";$kb=idx($pd,$x);if($kb&&idx($zf,$kb[0])!==null&&is_utf8($X)){$ld=true;$c=" data-name='".h("val[".bracket_escape($U[$kb[0]])."][".bracket_escape(substr($zf[$kb[0]],1))."][".bracket_escape($kb[1])."]")."' data-text='".($kb[2]?1:0)."'".(html_entity_decode(strip_tags($tf),ENT_QUOTES,"UTF-8")!==$X?" data-value='".h($X)."'":"");}echo"<td".(preg_match(number_type(),$Tn[$x])?" class='number'":"")."$c>$tf";}}$z=$s;echo($s?"</table>\n</div>":"<p class='message'>".'No rows.')."\n";return$I;}function
textarea($B,$Y,$K=10,$Ib=80,$og=JUSH,$Cd=0,$Ag=""){echo"<textarea name='".h($B)."' rows='$K' cols='$Ib' class='sqlarea jush-".h($og)."' spellcheck='false' wrap='off'".($Cd?" data-error-line='$Cd'":"").($Ag?" aria-labelledby='$Ag'":"").">\n";if(is_array($Y)){foreach($Y
as$X)echo
h($X[0])."\n\n\n";}else
echo
h($Y);echo"</textarea>";}function
select_input($c,array$Ui,$Y="",$Pj=""){if($Ui&&$Y!=""&&!isset($Ui[$Y]))$Ui=[$Y=>$Y]+$Ui;$en=($Ui?"select":"input");return"<$en$c".($Ui?"><option value=''>$Pj".optionlist($Ui,$Y,true)."</select>":" size='10' value='".h($Y)."' placeholder='$Pj'>");}function
json_row($x,$X=null,$Gd=true){static$me=true;if($me)echo"{";if($x!=""){echo($me?"":",")."\n\t\"".addcslashes($x,"\r\n\t\"\\/").'": '.($X!==null?($Gd?'"'.addcslashes($X,"\r\n\"\\/").'"':$X):'null');$me=false;}else{echo"\n}\n";$me=true;}}function
flat_collations(){$Hb=collations();return(is_array(reset($Hb))?call_user_func_array('array_merge',array_values($Hb)):$Hb);}function
edit_type($x,array$n,array$Hb,array$we=[],array$Wd=[]){$V=(string)$n["type"];echo"<td><select name='".h($x)."[type]' class='type' aria-labelledby='label-type'".on_help_value().">";if($V&&!array_key_exists($V,driver()->types())&&!isset($we[$V])&&!in_array($V,$Wd))$Wd[]=$V;$Bm=driver()->structuredTypes();if($we)$Bm['Foreign keys']=$we;echo
optionlist(array_merge($Wd,$Bm),$V),"</select><td>","<input name='".h($x)."[length]' value='".h($n["length"])."' size='3'".(!$n["length"]&&preg_match('~var(char|binary)$~',$V)?" class='required'":"")." aria-labelledby='label-length'>","<td class='options'>",($Hb?"<input list='collations' name='".h($x)."[collation]'".option_types($V,'('.text_type().')$')." value='".h($n["collation"])."' placeholder='(".'collation'.")'>":''),(driver()->unsigned?"<select name='".h($x)."[unsigned]'".option_types($V,'^$|'.number_type()).'><option>'.optionlist(driver()->unsigned,$n["unsigned"]).'</select>':''),(isset($n['on_update'])?"<select name='".h($x)."[on_update]'".option_types($V,'timestamp|datetime').'>'.optionlist([""=>"(".'ON UPDATE'.")","CURRENT_TIMESTAMP"],(preg_match('~^CURRENT_TIMESTAMP~i',$n["on_update"])?"CURRENT_TIMESTAMP":$n["on_update"])).'</select>':''),($we?"<select name='".h($x)."[on_delete]'".option_types($V,'`')."><option value=''>(".'ON DELETE'.")".optionlist(explode("|",driver()->onActions),$n["on_delete"])."</select>":"");}function
option_types($V,$Tn){return" data-types='".h($Tn)."'".(preg_match("~$Tn~",$V)?"":" class='hidden'");}function
process_length($y){if(JUSH=="mssql"&&preg_match('~^\s*\(?\s*max\s*\)?\s*$~i',$y))return"(max)";if(JUSH=="oracle"&&preg_match('~^\s*\(?\s*(\d+)\s+(CHAR|BYTE)\s*\)?\s*$~i',$y,$A))return"($A[1] ".strtoupper($A[2]).")";if(JUSH=="oracle"&&preg_match('~^\s*\(?\s*\*\s*,\s*(-?\d+)\s*\)?\s*$~',$y,$A))return"(*,$A[1])";$_d=driver()->enumLength;return(preg_match("~^\\s*\\(?\\s*$_d(?:\\s*,\\s*$_d)*+\\s*\\)?\\s*\$~",$y)&&preg_match_all("~$_d~",$y,$bh)?"(".implode(",",$bh[0]).")":preg_replace('~^[0-9].*~','(\0)',preg_replace('~[^-0-9,+()[\]]~','',$y)));}function
process_in($X){$X=preg_replace('~^\s*\(\s*(.*?)\s*\)\s*$~s','\1',$X);$Bk="'(?:[^']|'')*+'";$kg=(preg_match("~^\\s*$Bk(?:\\s*,\\s*$Bk)*+\\s*\$~",$X)&&preg_match_all("~$Bk~",$X,$bh)?array_map('Adminer\idf_unescape',$bh[0]):array_map('trim',explode(",",$X)));return"(".implode(", ",array_map('Adminer\q',$kg)).")";}function
process_between($X){$Bk="('(?:[^']|'')*+')";$Dk=(preg_match("~^\\s*$Bk\\s+AND\\s+$Bk\\s*\$~i",$X,$A)?[idf_unescape($A[1]),idf_unescape($A[2])]:preg_split('~\s+AND\s+~i',trim($X)));return(count($Dk)==2?q($Dk[0])." AND ".q($Dk[1]):"NULL AND NULL");}function
process_type(array$n,$Fb="COLLATE"){return" ".(is_user_type($n["type"])?idf_escape($n["type"]):$n["type"]).process_length($n["length"]).(preg_match(number_type(),$n["type"])&&in_array($n["unsigned"],driver()->unsigned)?" $n[unsigned]":"").(preg_match('~'.text_type().'~',$n["type"])&&$n["collation"]?" $Fb ".(JUSH=="mssql"&&preg_match('~^\w+$~',$n["collation"])?$n["collation"]:q($n["collation"])):"");}function
process_field(array$n,array$Pn){return[idf_escape(trim($n["field"])),process_type($Pn),($n["null"]?" NULL":" NOT NULL"),default_value($n),(preg_match('~timestamp|datetime~',$n["type"])&&$n["on_update"]?" ON UPDATE $n[on_update]".process_length($n["length"]):(preg_match('~'.geometry_type().'~',$n["type"])&&$n["srid"]!=""?" SRID ".number($n["srid"]):"")),(support("comment")&&$n["comment"]!=""?" COMMENT ".q($n["comment"]):""),($n["auto_increment"]?auto_increment():null),];}function
default_value(array$n){if($n["default"]===null)return"";$l=str_replace("\r","",$n["default"]);$Je=$n["generated"];$R=!preg_match('~]$~',$n["length"])&&(preg_match('~char|binary|text|clob|json|enum|set|String~',$n["type"])||driver()->enumLength($n));$vj=(JUSH=="sqlite"||(JUSH=="sql"&&$n["default_sql"]&&!preg_match("~^(current_timestamp(\\(\\d*\\))?|[bx]'[\\da-f]*')$~i",$l)));return(in_array($Je,driver()->generated)?(JUSH=="mssql"?" AS ($l)".($Je=="VIRTUAL"?"":" $Je"):" GENERATED ALWAYS AS ($l) $Je"):(preg_match('~^GENERATED ~i',$l)?" $l":" DEFAULT ".(!$n["default_sql"]&&($R||preg_match('~^(?![a-z])~i',$l))?(JUSH=="sql"&&preg_match('~text|json~',$n["type"])?"(".q($l).")":q($l)):($vj?"($l)":$l))));}function
edit_fields(array$o,array$Hb,$V="TABLE",array$we=[]){$o=array_values($o);$Cc=(($_POST?$_POST["defaults"]:get_setting("defaults"))?"":" class='hidden'");$Nb=(($_POST?$_POST["comments"]:get_setting("comments"))?"":" class='hidden'");echo"<thead><tr>\n",($V=="PROCEDURE"?"<td>":""),"<th id='label-name'>".($V=="TABLE"?'Column name':'Parameter name'),"<th id='label-type'>".'Type'."<textarea id='enum-edit' rows='4' cols='12' wrap='off' hidden></textarea>".script("qs('#enum-edit').onblur = editingLengthBlur;"),"<th id='label-length'>".'Length',"<th>".'Options';if($V!="TABLE"&&support("routine_default"))echo"<th id='label-default'>".'Default value';if($V=="TABLE")echo"<th id='label-null'>NULL\n","<th><input type='radio' name='auto_increment_col' value=''><abbr id='label-ai' title='".'Auto Increment'."'>A_I</abbr>",doc_link(['sql'=>"example-auto-increment.html",'mariadb'=>"auto_increment/",'sqlite'=>"autoinc.html",'pgsql'=>"datatype-numeric.html#DATATYPE-SERIAL",'cockroach'=>"serial",'mssql'=>"t-sql/statements/create-table-transact-sql-identity-property",]),"<th id='label-default'$Cc>".'Default value',(support("comment")?"<th id='label-comment'$Nb>".'Comment':"");$Eg=!support("move_col");echo"<td>".icon("plus","add[".($Eg?count($o):0)."]","+",'Add next',($Eg?on('click','editingAddLastRow'):"")),"<tbody".on('click','editingClick').on('input','editingInput').on('keydown','editingKeydown').">\n";foreach($o
as$s=>$n){$s++;$cj=$n[($_POST?"orig":"field")];$Rc=(isset($_POST["add"][$s-1])||(isset($n["field"])&&!idx($_POST["drop_col"],$s)))&&(support("drop_col")||$cj=="");echo"<tr".($Rc?"":" hidden").">\n",($V=="PROCEDURE"?"<td>".html_select("fields[$s][inout]",explode("|",driver()->inout),$n["inout"]):"")."<th>",(support("move_col")?icon("move","","↕",'Move')." ":"");if($Rc)echo"<input name='fields[$s][field]' value='".h($n["field"])."' data-maxlength='64' autocapitalize='off' aria-labelledby='label-name'".(isset($_POST["add"][$s-1])?" autofocus":"").">";echo
input_hidden("fields[$s][orig]",$cj);edit_type("fields[$s]",$n,$Hb,$we);if($V!="TABLE"&&support("routine_default"))echo"<td><input name='fields[$s][default]' value='".h($n["default"])."' aria-labelledby='label-default'>";if($V=="TABLE"){echo(JUSH=="sql"&&min_version(8,99)?"<input type='number' name='fields[$s][srid]'".option_types((string)$n["type"],geometry_type())." value='".h($n["srid"])."' min='0' placeholder='(SRID)' title='SRID'>":""),"<td><label class='block'>".checkbox("fields[$s][null]",1,$n["null"],"","","","label-null")."</label>","<td><label class='block'><input type='radio' name='auto_increment_col' value='$s'".($n["auto_increment"]?" checked":"")." aria-labelledby='label-ai'></label>","<td$Cc>".html_select("fields[$s][generated]",array_merge(["","DEFAULT","DEFAULT SQL"],driver()->generated),$n["generated"],"","label-default")." ";$c=" name='fields[$s][default]' aria-labelledby='label-default'";$Y=h($n["default"]);echo(preg_match('~\n~',$n["default"])?"<textarea$c rows='2' cols='30' style='vertical-align: bottom;'>\n$Y</textarea>":"<input$c value='$Y'>");if(support("comment")){$c=" name='fields[$s][comment]' data-maxlength='".(min_version(5.5)?1024:255)."' aria-labelledby='label-comment'";echo"<td$Nb>".adminer()->commentInput('COLUMN',$c,$n["comment"]);}}echo"<td>",(support("move_col")?icon("plus","add[$s]","+",'Add next')." ":""),($cj==""||support("drop_col")?icon("cross","drop_col[$s]","x",'Remove'):"");}}function
process_fields(array&$o){if($_POST["add"]){$o=array_values($o);array_splice($o,key($_POST["add"]),0,[[]]);}return$_POST["add"]||$_POST["drop_col"];}function
drop_create($ed,$i,$gd,$kn,$id,$Vg,$wh,$uh,$vh,$Ei,$di){if($_POST["drop"])query_redirect($ed,$Vg,$wh);elseif($Ei=="")query_redirect($i,$Vg,$vh);elseif(support("transaction_ddl")){driver()->begin();queries_redirect($Vg,$uh,queries($ed)&&queries($i)&&driver()->commit());driver()->rollback();}elseif($Ei!=$di){$lc=queries($i);queries_redirect($Vg,$uh,$lc&&queries($ed));if($lc&&$gd)queries($gd);}else
queries_redirect($Vg,$uh,queries($kn)&&queries($id)&&queries($ed)&&queries($i));}function
create_trigger($Ii,array$J){$rn=" $J[Timing] $J[Event]".(preg_match('~ OF~',$J["Event"])?" $J[Of]":"");return"CREATE TRIGGER ".idf_escape($J["Trigger"]).(JUSH=="mssql"?$Ii.$rn:$rn.$Ii).preg_replace('~[\s;]+$~',''," $J[Type]\n$J[Statement]").";";}function
q_dollar($R){$Ic='$$';while(strpos($R.$Ic,$Ic)!=strlen($R))$Ic='$_'.substr($Ic,1);return$Ic.$R.$Ic;}function
routine_collate($Gb){static$qb=[];if($Gb&&!$qb){foreach(collations()as$pb=>$_o){foreach((array)$_o
as$X)$qb[$X]=$pb;}}return($qb[$Gb]?"CHARACTER SET ".q($qb[$Gb])." ":"")."COLLATE";}function
create_routine($el,array$J){$O=[];$o=$J["fields"];ksort($o);foreach($o
as$n){if($n["field"]!=""){$Sf=(preg_match("~^(".driver()->inout.")\$~",$n["inout"])?$n["inout"]:"");$l=(support("routine_default")&&$n["default"]!=""?(JUSH=="mssql"?" = ":" DEFAULT ").$n["default"]:"");$O[]="\n  ".(JUSH=="mssql"?"@$n[field]".process_type($n).$l.($Sf?" $Sf":""):($Sf?"$Sf ":"").idf_escape($n["field"]).process_type($n,routine_collate($n["collation"])).$l);}}$Fc="";$Ui=[];foreach(routine_options($el)as$x=>$Ao){$Y=idx($J["options"],$x,"");if($x=="DEFINER")$Fc=($Y?" $x=".implode("@",array_map('Adminer\q',explode("@",$Y,2))):"");elseif(!$Ao){if($Y!="")$Ui[]="$x ".q($Y);}elseif($Y!=reset($Ao)&&in_array($Y,$Ao))$Ui[]=$Y;}$Cg=$J["language"];$Gc=preg_replace('~[\s;]+$~','',$J["definition"]);$ad=(JUSH=="pgsql"||($Cg&&$Cg!="sql"));$tj=($O?implode(",",$O)."\n":"");return"CREATE$Fc $el ".table(trim($J["name"])).(JUSH=="mssql"&&$el=="PROCEDURE"?rtrim($tj):" ($tj)").($el=="FUNCTION"?"\nRETURNS".process_type($J["returns"],routine_collate($J["returns"]["collation"])):"").($Cg?" LANGUAGE $Cg":"").($Ui?"\n".implode(" ",$Ui):"").($ad?" AS ".q_dollar("\n".trim($Gc)."\n"):(JUSH=="mssql"?"\nAS":"")."\n$Gc;");}function
remove_definer($G){$Fc=implode("@",array_map('Adminer\idf_escape',explode("@",logged_user(),2)));return
preg_replace('(^([A-Z =]+) DEFINER='.preg_quote($Fc).')','\1',$G);}function
object_name($V,$S,array$e){return
str_replace(["{table}","{columns}"],[$S,implode("_",$e)],adminer()->namePattern($V));}function
format_foreign_key(array$q,$B=""){$k=$q["db"];$oi=$q["ns"];return($B!=""?" CONSTRAINT ".idf_escape($B):"")." FOREIGN KEY (".implode(", ",array_map('Adminer\idf_escape',$q["source"])).") REFERENCES ".($k!=""&&$k!=$_GET["db"]?idf_escape($k).".":"").($oi!=""&&$oi!=$_GET["ns"]?idf_escape($oi).".":"").idf_escape($q["table"])." (".implode(", ",array_map('Adminer\idf_escape',$q["target"])).")".(preg_match("~^(".driver()->onActions.")\$~",$q["on_delete"])?" ON DELETE $q[on_delete]":"").(preg_match("~^(".driver()->onActions.")\$~",$q["on_update"])?" ON UPDATE $q[on_update]":"").($q["deferrable"]?" $q[deferrable]":"");}function
tar_file($p,$wn){$I=pack("a100a8a8a8a12a12",$p,644,0,0,decoct($wn->size),decoct(time()));$wb=8*32;for($s=0;$s<strlen($I);$s++)$wb+=ord($I[$s]);$I
.=sprintf("%06o\0 ",$wb);echo$I,str_repeat("\0",512-strlen($I));$wn->send();echo
str_repeat("\0",511-($wn->size+511)%512);}function
doc_version(){$Sl=connection()->server_info;if(JUSH=='oracle'){preg_match('~(?:.* |^)(\d+)\.\d+\.\d+\.\d+\.\d+~s',$Sl,$A);return($A[1]>=18?$A[1]:"19");}$Mk=(JUSH=='sql'||connection()->flavor=='cockroach'?'~^\d+\.\d+~':'~^\d\.?\d~');$Do=(preg_match($Mk,$Sl,$A)?$A[0]:"");if(JUSH=='mssql')return($Do>=15?"sql-server-ver$Do":($Do==12?"azuresqldb-current":"sql-server-2017"));return$Do;}function
doc_link(array$Kj,$ln="📖"){$Do=doc_version();$lo=['sql'=>"https://dev.mysql.com/doc/refman/$Do/en/",'sqlite'=>"https://www.sqlite.org/",'pgsql'=>"https://www.postgresql.org/docs/".(connection()->flavor=='cockroach'?"current":$Do)."/",'mssql'=>"https://learn.microsoft.com/en-us/sql/",'oracle'=>"https://docs.oracle.com/en/database/oracle/oracle-database/$Do/",];if(connection()->flavor=='maria'){$lo['sql']="https://mariadb.com/kb/en/";$Kj['sql']=($Kj['mariadb']?:str_replace(".html","/",$Kj['sql']));}if(connection()->flavor=='cockroach'&&$Kj['cockroach']){$lo['pgsql']="https://docs.cockroachlabs.com/docs/v$Do/";$Kj['pgsql']=$Kj['cockroach'];}return($Kj[JUSH]?" <a href='".h($lo[JUSH].$Kj[JUSH].(JUSH=='mssql'?"?view=$Do":""))."'".target_blank()." class='doc' title='".'Documentation'."'>$ln</a>":"");}function
db_size($k){if(!connection()->select_db($k))return"?";$I=0;foreach(table_status()as$T)$I+=$T["Data_length"]+$T["Index_length"];return
adminer()->formatSizeValue($I);}function
set_utf8mb4($i){static$O=false;if(!$O&&preg_match('~\butf8mb4~i',$i)){$O=true;echo"SET NAMES ".charset(connection()).";\n\n";}}if(DB==""&&isset($_GET["ns"]))redirect(remove_from_uri('ns'),null,301);if(!(DB!=""?connection()->select_db(DB):isset($_GET["sql"])||isset($_GET["dump"])||isset($_GET["database"])||isset($_GET["processlist"])||isset($_GET["privileges"])||isset($_GET["user"])||isset($_GET["variables"])||$_GET["script"]=="connect")){if(DB!=""||$_GET["refresh"]){restart_session();set_session("dbs",null);}if(DB!="")page_header('Database'.": ".h(DB),adminer()->error(),true,"","db");else{if(!isset($_GET["db"])&&support("single_db")){$j=adminer()->databases();if($j)redirect(ME."db=".url_escape($j[0]));}if($_POST["db"]&&!$m)queries_redirect(substr(ME,0,-1),'Databases have been dropped.',drop_databases($_POST["db"]));page_header('Select database',$m,false);echo"<p class='links'>\n";foreach(['database'=>'Create database','privileges'=>'Privileges','processlist'=>'Process list','variables'=>'Variables','status'=>'Status',]as$x=>$X){if(support($x))echo"<a href='".h(ME)."$x='>$X</a>\n";}echo"<p>".sprintf('%s version: %s through PHP extension %s',get_driver(DRIVER),"<b>".h(connection()->server_info)."</b>","<b>".connection()->extension."</b>")."\n","<p>".sprintf('Logged in as: %s',"<b>".h(logged_user())."</b>")."\n";$j=adminer()->databases();$ke=$_GET["filter"];if($ke!=""){foreach($j
as$x=>$k){if(stripos($k,$ke)===false)unset($j[$x]);}}if($j){$rl=support("scheme");echo"<form method='post'>\n","<table class='checkable odds'".on('click','tableClick').on('dblclick','tableClick').">\n","<thead><tr>".(support("database")?"<td class='hover'>":"")."<th".(JUSH!='mssql'?" aria-sort='ascending'":"").">".'Database'.(get_session("dbs")!==null?" - <a href='".h(ME)."refresh=1'>".'Refresh'."</a>":"")."<th>".'Collation'."<th>".'Tables'."<th>".'Size'." - <a href='".h(ME)."dbsize=1'".on('click','ajaxSetHtml',ME."script=connect").">".'Compute'."</a>"."<tbody>\n";$j=($_GET["dbsize"]?count_tables($j):array_flip($j));$s=0;foreach($j
as$k=>$U){$dl=h(preg_replace('~&db=[^&]*~','',ME))."db=".url_escape($k);$t="db-".($s++);echo"<tr>".(support("database")?"<td class='hover'>".checkbox("db[]",$k,in_array($k,(array)$_POST["db"]),"","","",$t):""),"<th><a href='$dl' id='$t'>".h($k)."</a>";$Gb=h(db_collation($k,[]));echo"<td>".(support("database")?"<a href='$dl".($rl?"&amp;ns=":"")."&amp;database=' title='".'Alter database'."'>$Gb</a>":$Gb),"<td align='right'><a href='$dl&amp;schema=' id='tables-".h($k)."' title='".'Database schema'."'>".($_GET["dbsize"]?format_number($U):"?")."</a>","<td align='right' id='size-".h($k)."'>".($_GET["dbsize"]?db_size($k):"?"),"\n";}echo"</table>\n",(support("database")?"<div class='footer'><div>\n"."<fieldset><legend>".'Selected'." <span id='selected'></span></legend><div>\n"."<input type='hidden' name='all' value=''".on('click','countDbs').">\n"."<input type='submit' name='drop' value='".'Drop'."'".confirm().">\n"."</div></fieldset>\n"."</div></div>\n":""),input_token(),"</form>\n",script("tableCheck();");}$oa=adminer();$Tj=($oa
instanceof
Plugins?$oa->plugins:[]);$dd=($oa
instanceof
Plugins?$oa->drivers:[]);$Oc=design_checksums();if($Tj||$dd||$Oc){$xb=($oa
instanceof
Plugins?$oa->checksums():[]);$xi=Plugins::officialChecksums();$go=function($ko){return" (<a href='$ko'".target_blank()." class='update'>".VERSION."</a>)";};$Sj=function($ge)use($xb,$xi,$go){return($xb[$ge]&&$xi[$ge]&&$xb[$ge]!==$xi[$ge]?$go("https://www.adminer.org/plugins/?version=".VERSION):"");};echo"<div class='plugins'>\n","<h3>".'Loaded plugins'."</h3>\n<ul>\n";foreach($Tj
as$Qj){$Kk=new
\ReflectionObject($Qj);$Lc=Plugins::describe($Qj);echo"<li><b>".h(Plugins::pluginName($Qj))."</b>".($Lc!=""?": $Lc":"").$Sj(basename((string)$Kk->getFileName(),'.php'))."\n";}foreach($dd
as$t=>$B)echo"<li><b>".h($t)."</b>: ".h($B).$Sj(basename((string)$oa->driverFiles[$t],'.php'))."\n";if($Oc){$zi=official_design_checksums();foreach($Oc
as$p=>$Nc){list($B,$wb)=$Nc;$yi=$zi["$B/$p"];echo"<li><b>".h($p)."</b>".h($B?": $B":"").($yi&&$yi!==$wb?$go("https://www.adminer.org/?version=".VERSION."#extras"):"")."\n";}}echo"</ul>\n";adminer()->pluginsLinks();echo"</div>\n";}}page_footer("db");exit;}if(support("scheme")){if(DB!=""&&$_GET["ns"]!==""){if(!isset($_GET["ns"]))redirect(preg_replace('~&db=[^&]+~','\0&ns='.url_escape(get_schema()),relative_uri()));if(!set_schema($_GET["ns"]))page_header('Schema'.h(": $_GET[ns]"),adminer()->error(),true,"","ns");}}adminer()->afterConnect();class
TmpFile{private$handler;var$size=0;function
__construct(){$this->handler=tmpfile();}function
write($bc){$this->size+=strlen($bc);fwrite($this->handler,$bc);}function
send(){fseek($this->handler,0);fpassthru($this->handler);fclose($this->handler);}}if($_GET["select"]!=""&&($_POST["edit"]||$_POST["clone"])&&!$_POST["save"])$_GET["edit"]=$_GET["select"];if(isset($_GET["callf"]))$_GET["call"]=$_GET["callf"];if(isset($_GET["function"]))$_GET["procedure"]=$_GET["function"];if(isset($_GET["download"])){$a=$_GET["download"];$o=fields($a);header("Content-Type: application/octet-stream");$Ao=array_merge((array)$_GET["where"],(array)$_GET["val"]);header("Content-Disposition: attachment; filename=".friendly_url("$a-".implode("_",$Ao)).".".friendly_url($_GET["field"]));$M=[idf_escape($_GET["field"])];$H=driver()->select($a,$M,[where($_GET,$o)],$M);$J=($H?$H->fetch_row():[]);echo
driver()->value($J[0],$o[$_GET["field"]]);exit;}elseif(isset($_GET["table"])){$a=$_GET["table"];$o=fields($a);if(!$o)$m=adminer()->error();$T=table_status1($a);$B=adminer()->tableName($T);$m=$m?:h($T["Error"]);page_header(($o&&is_view($T)?$T['Engine']=='materialized view'?'Materialized view':'View':'Table').": ".($B!=""?$B:h($a)),$m,[],"",(!$o&&driver()->primary==""),($o?doc_link([JUSH=>driver()->tableHelp($a,is_view($T))]):""));$cl=[];foreach($o
as$x=>$n)$cl+=$n["privileges"];adminer()->selectLinks($T,(isset($cl["insert"])||!support("table")?"":null));$f=$T["Comment"];if($f!="")echo"<p class='nowrap'>".'Comment'.": ".adminer()->commentValue('TABLE',$f)."\n";if($o)adminer()->tableStructurePrint($o,$T);function
tables_links(array$U){echo"<ul>\n";foreach($U
as$J){$_=preg_replace('~&ns=[^&]*~',"&ns=".url_escape($J["ns"]),ME);echo"<li><a href='".h($_."table=".url_escape($J["table"]))."'>".($J["ns"]!=$_GET["ns"]?"<b>".h($J["ns"])."</b>.":"").h($J["table"])."</a>";}echo"</ul>\n";}$Qf=driver()->inheritsFrom($a);if($Qf){echo"<h3>".'Inherits from'."</h3>\n";tables_links($Qf);}if(support("indexes")&&driver()->supportsIndex($T)){echo"<div>\n","<h3 id='indexes'>".'Indexes'."</h3>\n";$w=indexes($a);if($w)adminer()->tableIndexesPrint($w,$T);if(driver()->supportsAlterIndex($T))echo'<p class="links hover"><a href="'.h(ME).'indexes='.url_escape($a).'">'.'Alter indexes'."</a>\n";echo"</div>\n";}if(!is_view($T)&&driver()->supportsAlterTable($T)){if(fk_support($T)){echo"<div>\n","<h3 id='foreign-keys'>".'Foreign keys'."</h3>\n";$we=foreign_keys($a);$za=function_exists('Adminer\alter_table');if($we){echo"<table>\n","<thead><tr><th>".'Source'."<th>".'Target'."<th>".'ON DELETE'."<th>".'ON UPDATE'.($za?"<td class='hover'>":"")."<tbody>\n";$s=0;foreach($we
as$B=>$q){$t="fk-".($s++);echo"<tr".(!is_int($B)?" title='".h($B)."'":"").">","<th id='$t'><i>".implode("</i>, <i>",array_map('Adminer\h',$q["source"]))."</i>";$_=($q["db"]!=""?preg_replace('~&db=[^&]*~',"&db=".url_escape($q["db"]),ME):($q["ns"]!=""?preg_replace('~&ns=[^&]*~',"&ns=".url_escape($q["ns"]),ME):ME));echo"<td><a href='".h($_."table=".url_escape($q["table"]))."'>".($q["db"]!=""&&$q["db"]!=DB?"<b>".h($q["db"])."</b>.":"").($q["ns"]!=""&&$q["ns"]!=$_GET["ns"]?"<b>".h($q["ns"])."</b>.":"").h($q["table"])."</a>","(<i>".implode("</i>, <i>",array_map('Adminer\h',$q["target"]))."</i>)","<td>".h($q["on_delete"]),"<td>".h($q["on_update"]),($za?'<td class="hover"><a href="'.h(ME.'foreign='.url_escape($a).'&name='.url_escape($B)).'"'." id='$t-alter' aria-labelledby='$t-alter $t'>".'Alter'.'</a>':''),"\n";}echo"</table>\n";}echo($za?'<p class="links hover"><a href="'.h(ME).'foreign='.url_escape($a).'">'.'Create foreign key'."</a>\n":''),"</div>\n";}if(support("check")){echo"<div>\n","<h3 id='checks'>".'Checks'."</h3>\n";$sb=driver()->checkConstraints($a);if($sb){echo"<table>\n";$s=0;foreach($sb
as$x=>$X){$t="check-".($s++);echo"<tr".($x!=$X?" title='".h($x)."'":"").">","<td id='$t'><code class='sql jush-".JUSH."'>".shorten_utf8(preg_replace('~\s+~',' ',ltrim($X)),80,"</code>"),"<td class='hover'><a href='".h(ME.'check='.url_escape($a).'&name='.url_escape($x))."' id='$t-alter' aria-labelledby='$t-alter $t'>".'Alter'."</a>","\n";}echo"</table>\n";}echo'<p class="links hover"><a href="'.h(ME).'check='.url_escape($a).'">'.'Create check'."</a>\n","</div>\n";}}if(support(is_view($T)?"view_trigger":"trigger")&&driver()->supportsAlterTable($T)){echo"<div>\n","<h3 id='triggers'>".'Triggers'."</h3>\n";$Mn=triggers($a);if($Mn){echo"<table>\n";$s=0;foreach($Mn
as$x=>$X){$t="trigger-".($s++);echo"<tr valign='top'><td>".h($X[0])."<td>".h($X[1])."<th id='$t'>".h($x)."<td class='hover'><a href='".h(ME.'trigger='.url_escape($a).'&name='.url_escape($x))."' id='$t-alter' aria-labelledby='$t-alter $t'>".'Alter'."</a>";$el=$X[2];if($el){$gl=preg_replace('~&ns=[^&]*~',"&ns=".url_escape($el["ns"]),ME).'function='.url_escape($el["function"]).'&name='.url_escape($el["name"]);echo", <a href='".h($gl)."' title='".h($el["name"])."' id='$t-function' aria-labelledby='$t-function $t'>".'Alter function'."</a>";}echo"\n";}echo"</table>\n";}echo'<p class="links hover"><a href="'.h(ME).'trigger='.url_escape($a).'">'.'Create trigger'."</a>\n","</div>\n";}$Yl=driver()->shadowTables($a);if($Yl){echo"<h3 id='shadow-tables'>".'Shadow tables'."</h3>\n";tables_links($Yl);}$Pf=driver()->inheritedTables($a);if($Pf){echo"<h3 id='partitions'>".'Inherited by'."</h3>\n";$yj=driver()->partitionsInfo($a);if($yj)echo"<p><code class='sql jush-".JUSH."'>BY ".h("$yj[partition_by]($yj[partition])")."</code>\n";tables_links($Pf);}}elseif(isset($_GET["schema"])){page_header('Database schema',"",[],h(DB.($_GET["ns"]?".$_GET[ns]":"")));function
schema_column($S,array$Jk,array&$e){if(!isset($e[$S])){$e[$S]=0;foreach((array)idx($Jk,$S)as$B=>$Lk){if($B!=$S)$e[$S]=max($e[$S],schema_column($B,$Jk,$e)+1);}}return$e[$S];}function
type_class($V){foreach(['char'=>'text','date'=>'time|year','binary'=>'blob','enum'=>'set',]as$x=>$X){if(preg_match("~$x|$X~",$V))return" class='$x'";}}$Vm=[];$Xm=[];$Wm=[];$de=[];$ca=($_GET["schema"]?:$_COOKIE["adminer_schema-".str_replace(".","_",DB)]);preg_match_all('~([^:]+):([-0-9.]+)x([-0-9.]+)(_|$)~',$ca,$bh,PREG_SET_ORDER);foreach($bh
as$s=>$A){$Vm[$A[1]]=[(float)$A[2],(float)$A[3]];$Xm[]="\n\t'".js_escape($A[1])."': [ $A[2], $A[3] ]";}$L=[];$Jk=[];$we=[];$xa=driver()->allFields();$lf=[];$Ym=[];foreach(table_status('',true)as$S=>$T){if(!is_view($T)){if(adminer()->tableName($T)!=""&&!$T["dependent"])$Ym[$S]=$T;else$lf[$S]=true;}}foreach($Ym
as$S=>$T){$F=0;$L[$S]["fields"]=[];foreach($xa[$S]as$n){$F+=1.25;$de[$S][$n["field"]]=$F;$L[$S]["fields"][$n["field"]]=$n;}foreach(adminer()->foreignKeys($S)as$X){if($X["db"]==""&&$X["ns"]==""&&!$lf[$X["table"]]){$we[$S][]=$X;$Jk[$X["table"]][$S]=[];}}}$e=[];$Ne=[];$Qo=[];$Ue=[];foreach(array_keys($L)as$B)schema_column($B,$Jk,$e);arsort($e);foreach($e
as$B=>$d){$Ch=null;foreach((array)idx($we,$B)as$X){if($X["table"]!=$B&&$L[$X["table"]])$Ch=($Ch===null?$e[$X["table"]]:min($Ch,$e[$X["table"]]));}$e[$B]=max($d,(int)$Ch-1);}$an=[];foreach($L
as$B=>$S){$d=$e[$B];$Ne[$d][]=$B;$on=.75*strlen($B);foreach($S["fields"]as$n)$on=max($on,.65*strlen($n["field"]));$an[$B]=ceil($on)+1;$Qo[$d]=max(idx($Qo,$d,0),$an[$B]);}foreach($we
as$B=>$_o){foreach($_o
as$X){$Te=$e[$B]+(idx($e,$X["table"],$e[$B])>$e[$B]?1:0);$Ue[$Te]=idx($Ue,$Te,0)+1;}}ksort($Ne);$jf=0;$Po=0;$Jb=0;$fk=null;$Rm=[];foreach($Ne
as$d=>$U){if($fk!==null){$Jb=round($Jb+$Qo[$fk]+1.7+idx($Ue,$d,0)*.1,1);$C=[];foreach($U
as$B){$Gm=0;$ic=0;$Yh=array_keys((array)idx($Jk,$B));foreach((array)idx($we,$B)as$X)$Yh[]=$X["table"];foreach($Yh
as$Qh){if($L[$Qh]&&$e[$Qh]<$d){$Gm+=$L[$Qh]["pos"][0];$ic++;}}$C[$B]=($ic?$Gm/$ic:$jf);}asort($C);$U=array_keys($C);}$zn=0;foreach($U
as$B){$F=1.25*count($L[$B]["fields"]);$L[$B]["pos"]=($Vm[$B]?:[$zn,$Jb]);$Rm[$B]=$L[$B]["pos"][1];$zn+=2.5+$F;$jf=max($jf,$L[$B]["pos"][0]+2.5+$F);$Po=max($Po,round($L[$B]["pos"][1]+$Qo[$d],1));if(!$Vm[$B])$Wm[]="\n\t'".js_escape($B)."': [ ".$L[$B]["pos"][0].", ".$L[$B]["pos"][1]." ]";}$fk=$d;}$Ig=[];$Ua=[];foreach($we
as$B=>$_o){foreach($_o
as$X){$gn=idx($Rm,$X["table"],$Rm[$B]);$jm=$Rm[$B]+$Qo[$e[$B]];$bl=($gn-1>$jm);$Gg=($bl?$jm+1:min($Rm[$B],$gn)-1);$Ta=idx($Ua,(string)$Gg,0);$Ua[(string)$Gg]=$Ta+1;$Gg=round($bl?min($Gg+$Ta*.1,$gn-1):$Gg-$Ta*.1,1);while($Ig[(string)$Gg])$Gg-=.0001;$L[$B]["references"][$X["table"]][(string)$Gg]=[$X["source"],$X["target"]];$Jk[$X["table"]][$B][(string)$Gg]=$X["target"];$Ig[(string)$Gg]=true;}}echo'<div id="schema" style="height: ',$jf,'em; width: ',$Po,'em;">
<script',nonce(),'>
const tablePos = {',implode(",",$Xm)."\n",'};
const tablePosDefault = {',implode(",",$Wm)."\n",'};
const em = qs(\'#schema\').offsetHeight / ',$jf,';
document.onmousemove = schemaMousemove;
document.onmouseup = event => schemaMouseup(event, \'',js_escape(DB),'\');
</script>
';foreach($L
as$B=>$S){echo"<div class='table'".on('mousedown','schemaMousedown')." style='top: ".$S["pos"][0]."em; left: ".$S["pos"][1]."em; width: ".$an[$B]."em;'>",'<a href="'.h(ME).'table='.url_escape($B).'"><b>'.h($B)."</b></a>";foreach($S["fields"]as$n){$X='<span'.type_class($n["type"]).' title="'.h($n["type"].($n["length"]?"($n[length])":"").($n["null"]?" NULL":'')).'">'.h($n["field"]).'</span>';echo"<br>".($n["primary"]?"<i>$X</i>":$X);}foreach((array)$S["references"]as$hn=>$Lk){foreach($Lk
as$Gg=>$Gk){$Hg=$Gg-$S["pos"][1];$Dm=($Hg>0?"left: 100%; width: calc($Hg"."em - 100%)":"left: $Hg"."em");$Po=($Hg>0?"100%":(-$Hg)."em");$s=0;foreach($Gk[0]as$im)echo"\n<div class='references' title='".h($hn)."' id='refs$Gg-".($s++)."' style='$Dm"."; top: ".$de[$B][$im]."em; padding-top: .5em;'>"."<div style='border-top: 1px solid gray; width: $Po;'></div></div>";}}foreach((array)$Jk[$B]as$hn=>$Lk){foreach($Lk
as$Gg=>$in){$Hg=$Gg-$S["pos"][1];$s=0;foreach($in
as$fn)echo"\n<div class='references arrow' title='".h($hn)."' id='refd$Gg-".($s++)."' style='left: $Hg"."em; top: ".$de[$B][$fn]."em;'>"."<div style='height: .5em; border-bottom: 1px solid gray; width: ".(-$Hg)."em;'></div>"."</div>";}}echo"\n</div>\n";}foreach($L
as$B=>$S){foreach((array)$S["references"]as$hn=>$Lk){if($L[$hn]){foreach($Lk
as$Gg=>$Gk){$Dh=$jf;$jh=-10;foreach($Gk[0]as$x=>$im){$Vj=$S["pos"][0]+$de[$B][$im];$Wj=$L[$hn]["pos"][0]+$de[$hn][$Gk[1][$x]];$Dh=min($Dh,$Vj,$Wj);$jh=max($jh,$Vj,$Wj);}echo"<div class='references' id='refl$Gg' style='left: $Gg"."em; top: $Dh"."em; padding: .5em 0;'><div style='border-right: 1px solid gray; margin-top: 1px; height: ".($jh-$Dh)."em;'></div></div>\n";}}}}echo'</div>
<p class="links"><a href="',h(ME."schema=".url_escape($ca)),'" id="schema-link">Permanent link</a>
';}elseif(isset($_GET["dump"])){$a=$_GET["dump"];if($_POST&&!$m){$l=["auto_increment"=>''];foreach(["type","routine","event","trigger"]as$Im){if(support($Im))$l[$Im."s"]='';}save_settings(array_intersect_key($_POST+$l,array_flip(["output","format","db_style","schema_style","table_style","data_style"])+$l),"adminer_export");$wa=(DB==""||$_GET["ns"]==="");$U=array_flip((array)$_POST["tables"])+array_flip((array)$_POST["data"]);$Sd=dump_headers((count($U)==1?key($U):DB),($wa||count($U)>1));$hg=preg_match('~sql~',$_POST["format"]);if($hg){echo"-- Adminer ".VERSION." ".get_driver(DRIVER)." ".str_replace("\n"," ",connection()->server_info)." dump\n\n";if(JUSH=="sql"){echo"SET NAMES utf8;
SET time_zone = '+00:00';
SET foreign_key_checks = 0;
".($_POST["data_style"]?"SET sql_mode = 'NO_AUTO_VALUE_ON_ZERO';
":"")."
";connection()->query("SET time_zone = '+00:00'");connection()->query("SET sql_mode = ''");}}$Dm=$_POST["db_style"];$j=[DB];if(DB==""){$j=$_POST["databases"];if(is_string($j))$j=explode("\n",rtrim(str_replace("\r","",$j),"\n"));}foreach((array)$j
as$k){adminer()->dumpDatabase($k);if(connection()->select_db($k)){if($hg&&$Dm)echo
use_sql($k,$Dm).";\n\n";foreach(($_GET["ns"]===""?(array)$_POST["schemas"]:(DB!=""||!support("scheme")?[""]:adminer()->schemas()))as$L){if($L!=""){if(DB==""&&information_schema(DB,$L))continue;set_schema($L);}if($hg&&$_POST["schema_style"]&&function_exists('Adminer\use_schema_sql'))echo
use_schema_sql($_GET["ns"],$_POST["schema_style"]).";\n\n";$_m=($_POST["table_style"]||$_POST["data_style"]?table_status('',true):[]);$Rd=[];$vc=[];foreach($_m
as$B=>$T){if($wa||in_array($B,(array)$_POST["tables"]))$Rd[$B]=$T;if($wa||in_array($B,(array)$_POST["data"]))$vc[$B]=$T;}if($hg){if($_POST["table_style"]=="DROP+CREATE"&&function_exists('Adminer\drop_sql'))echo
drop_sql($Rd);if($_POST["data_style"]=="TRUNCATE+INSERT"&&function_exists('Adminer\truncate_all_sql')){$Nn=[];foreach($vc
as$B=>$T){if(!is_view($T)&&!($_POST["table_style"]=="DROP+CREATE"&&isset($Rd[$B])))$Nn[]=$B;}echo
truncate_all_sql($Nn);}$lj="";if($_POST["types"]){foreach(types()as$t=>$V){$Gc=type_definition($t);$ti=($Gc["kind"]=='d'?"DOMAIN":"TYPE");if($Gc["definition"])$lj
.=($Dm!='DROP+CREATE'?"DROP $ti IF EXISTS ".table($V).";;\n":"")."CREATE $ti ".table($V)." $Gc[definition];\n\n";else$lj
.="-- Could not export type ".preg_replace('~[\r\n]+~',' ',$V)."\n\n";}}if($_POST["routines"]){foreach(routines()as$J){$B=$J["ROUTINE_NAME"];$el=$J["ROUTINE_TYPE"];$Of=routine($J["SPECIFIC_NAME"],$el);if($Of["definition"]!=""){$i=create_routine($el,["name"=>$B]+$Of);set_utf8mb4($i);$lj
.=($Dm!='DROP+CREATE'?"DROP $el IF EXISTS ".table($B).";;\n":"")."$i;\n\n";}else$lj
.="-- Could not export ".strtolower($el)." ".preg_replace('~[\r\n]+~',' ',$B)."\n\n";}}if($_POST["events"]){foreach(get_rows("SHOW EVENTS",null,"-- ")as$J){$i=remove_definer(get_val("SHOW CREATE EVENT ".idf_escape($J["Name"]),3));set_utf8mb4($i);$lj
.=($Dm!='DROP+CREATE'?"DROP EVENT IF EXISTS ".idf_escape($J["Name"]).";;\n":"")."$i;;\n\n";}}echo($lj&&JUSH=='sql'?"DELIMITER ;;\n\n$lj"."DELIMITER ;\n\n":$lj);}if($_POST["table_style"]||$_POST["data_style"]){$Fo=[];$Dj=[];$zk=[];foreach($_m
as$B=>$T){if(isset($_m[$T["partition_of"]]))$Dj[$T["partition_of"]][]=$B;else$zk[]=$B;}$Yi=[];while($zk){$B=array_shift($zk);$Yi[$B]=$_m[$B];$zk=array_merge((array)$Dj[$B],$zk);}foreach($Yi
as$B=>$T){$S=array_key_exists($B,$Rd);$tc=(array_key_exists($B,$vc)&&!array_intersect((array)$Dj[$B],array_keys($vc)));if($S||$tc){$wn=null;if($Sd=="tar"){$wn=new
TmpFile;ob_start([$wn,'write'],1e5);}adminer()->dumpTable($B,($S?$_POST["table_style"]:""),(is_view($T)?2:0));if(is_view($T))$Fo[]=$B;elseif($tc){$o=fields($B);$M=["*"];$fc=convert_fields($o,$o);if($fc)$M[]=substr($fc,2);adminer()->dumpData($B,$_POST["data_style"],"",$M);}if($hg&&$_POST["triggers"]&&$S&&($Mn=trigger_sql($B)))echo"\nDELIMITER ;;\n$Mn\nDELIMITER ;\n";if($Sd=="tar"){ob_end_flush();tar_file((DB!=""?"":"$k/")."$B.csv",$wn);}elseif($hg)echo"\n";}}if($hg&&$_POST["table_style"]&&function_exists('Adminer\foreign_keys_sql')){foreach($Rd
as$B=>$T){if(!is_view($T))echo
foreign_keys_sql($B);}}if($hg){foreach($Fo
as$Eo)adminer()->dumpTable($Eo,$_POST["table_style"],1);}if($Sd=="tar")echo
pack("x1024");}}}}adminer()->dumpFooter();exit;}page_header('Export',$m,($_GET["export"]!=""?["table"=>$_GET["export"]]:[]),h(DB));echo'
<form method="post">
<table class="layout">
';$zc=['','USE','DROP+CREATE','CREATE'];$pl=(JUSH=="mssql"?['','DROP+CREATE','CREATE']:$zc);$Zm=['','DROP+CREATE','CREATE'];$uc=['','TRUNCATE+INSERT','INSERT'];if(JUSH=="sql")$uc[]='INSERT+UPDATE';$J=get_settings("adminer_export");if(!$J)$J=["output"=>"text","format"=>"sql","db_style"=>(DB!=""?"":"CREATE"),"schema_style"=>"","table_style"=>"DROP+CREATE","data_style"=>"INSERT"];echo"<tr><th>".'Output'."<td>".html_radios("output",adminer()->dumpOutput(),$J["output"])."\n","<tr><th>".'Format'."<td>".html_radios("format",adminer()->dumpFormat(),$J["format"])."\n",(JUSH=="sqlite"?"":"<tr><th>".'Database'."<td>".html_select('db_style',$zc,$J["db_style"]).(support("type")?checkbox("types",1,$J["types"],'User types'):"").(support("routine")?checkbox("routines",1,$J["routines"],'Routines'):"").(support("event")?checkbox("events",1,$J["events"],'Events'):"")),(function_exists('Adminer\use_schema_sql')?"<tr><th>".'Schema'."<td>".html_select('schema_style',$pl,$J["schema_style"]):""),"<tr><th>".'Tables'."<td>".html_select('table_style',$Zm,$J["table_style"]).checkbox("auto_increment",1,$J["auto_increment"],'Auto Increment').(support("trigger")?checkbox("triggers",1,$J["triggers"],'Triggers'):""),"<tr><th>".'Data'."<td>".html_select('data_style',$uc,$J["data_style"]),'</table>
';adminer()->dumpPrint();echo'<p><input type=\'submit\' value=\'Export\'>
',input_token(),'
<table',on('click','dumpClick'),'>
';$dk=[];if($_GET["ns"]===""&&support("scheme")){echo"<thead><tr><th style='text-align: left;'>","<label class='block'><input type='checkbox' id='check-schemas' checked class='jsonly' title='".'All'."'".on('click','formCheck','^schemas\[').">".'Schema'."</label>","<tbody>\n";foreach(adminer()->schemas()as$L){if(!information_schema(DB,$L))echo"<tr><td>".checkbox("schemas[]",$L,true,$L,"","block")."\n";}}elseif(DB!=""){$ub=($a!=""?"":" checked");echo"<thead><tr>","<th style='text-align: left;'><label class='block'><input type='checkbox' id='check-tables'$ub class='jsonly' title='".'All'."'".on('click','formCheck','^tables\[').">".'Table'."</label>","<th style='text-align: right;'><label class='block'>".'Data'."<input type='checkbox' id='check-data'$ub class='jsonly' title='".'All'."'".on('click','formCheck','^data\[')."></label>","<tbody>\n";$Fo="";$cn=tables_list();foreach($cn
as$B=>$V){$ck=preg_replace('~_.*~','',$B);$ub=($a==""||$a==(substr($a,-1)=="%"?"$ck%":$B));$jk="<tr><td>".checkbox("tables[]",$B,$ub,$B,"","block");if($V!==null&&!preg_match('~table~i',$V))$Fo
.="$jk\n";else
echo"$jk<td align='right'><label class='block'><span id='Rows-".h($B)."'></span>".checkbox("data[]",$B,$ub)."</label>\n";$dk[$ck]++;}echo$Fo;if($cn)echo
script("ajaxSetHtml('".js_escape(ME)."script=db');");}else{$j=adminer()->databases();echo"<thead><tr><th style='text-align: left;'>","<label class='block'>".($j?"<input type='checkbox' id='check-databases'".($a==""?" checked":"")." class='jsonly' title='".'All'."'".on('click','formCheck','^databases\[').">":"").'Database'."</label>","<tbody>\n";if($j){foreach($j
as$k){if(!information_schema($k)){$ck=preg_replace('~_.*~','',$k);echo"<tr><td>".checkbox("databases[]",$k,$a==""||$a=="$ck%",$k,"","block")."\n";$dk[$ck]++;}}}else
echo"<tr><td><textarea name='databases' rows='10' cols='20'></textarea>";}echo'</table>
</form>
';$me=true;foreach($dk
as$x=>$X){if($x!=""&&$X>1){echo($me?"<p>":" ")."<a href='".h(ME)."dump=".url_escape("$x%")."'>".h($x)."</a>";$me=false;}}}elseif(isset($_GET["privileges"])){page_header('Privileges');echo'<p class="links"><a href="'.h(ME).'user=">'.'Create user'."</a>";$H=connection()->query("SELECT User, Host FROM mysql.".(DB==""?"user":"db WHERE ".q(DB)." LIKE Db")." ORDER BY Host, User");$Le=$H;if(!$H)$H=connection()->query("SELECT SUBSTRING_INDEX(CURRENT_USER, '@', 1) AS User, SUBSTRING_INDEX(CURRENT_USER, '@', -1) AS Host");echo"<form><p>\n";hidden_fields_get();echo
input_hidden("db",DB),($Le?"":input_hidden("grant")),"<table class='odds'>\n","<thead><tr><th>".'Username'."<th>".'Server'."<td class='hover'><tbody>\n";$s=0;while($J=$H->fetch_assoc()){$t="user-".($s++);echo"<tr><td id='$t'>".h($J["User"]),"<td id='$t-host'>".h($J["Host"]),'<td class="hover"><a href="'.h(ME.'user='.url_escape($J["User"]).'&host='.url_escape($J["Host"])).'"'." id='$t-edit' aria-labelledby='$t-edit $t $t-host'>".'Edit'."</a>\n";}if(!$Le||DB!="")echo"<tr><td><input name='user' autocapitalize='off'>","<td><input name='host' value='localhost' autocapitalize='off'>","<td class='hover'><input type='submit' value='".'Edit'."'>\n";echo"</table>\n","</form>\n";}elseif(isset($_GET["sql"])){$Qg=driver()->lineComment();$km="(?:\\s|\xEF\xBB\xBF|".driver()->blockComment()."[\s\S]*?\\*/|(?:$Qg)[^\n]*\n?|--\r?\n)";$tm="~^(?:$km|;)*+(ATTACH|VACUUM\\b.*\\bINTO)\\b~is";if(!$m&&$_POST["export"]&&JUSH=="sqlite"&&preg_match($tm,$_POST["query"],$A)!==0)$m=sprintf('%s queries are not supported.',preg_match('~ATTACH~i',$A[1])?'ATTACH':'VACUUM INTO');if(!$m&&$_POST["export"]){save_settings(["output"=>$_POST["output"],"format"=>$_POST["format"]],"adminer_import");dump_headers("sql");if($_POST["format"]=="sql")echo"$_POST[query]\n";else{adminer()->dumpTable("","");adminer()->dumpData("","table",$_POST["query"]);adminer()->dumpFooter();}exit;}if(!$m&&$_POST["val"]){$ra=0;$Em=true;$lb=[];$ml=0;foreach($_POST["val"]as$K)$ml+=count($K);$Wa=$ml>1&&driver()->begin();foreach($_POST["val"]as$Pm=>$K){$S=bracket_escape($Pm,true);$o=fields($S);$Qm=indexes($S);foreach($K
as$u=>$J){parse_str(bracket_escape($u,true),$Z);$Xn=[];foreach($Z["where"]as$x=>$X)$Xn[bracket_escape($x,true)]=$X;if(!$o||$Z["null"]||array_diff_key($Xn,$o)||!unique_array($Xn,$Qm)){$Em=false;break
2;}$O=[];$M=[];foreach($J
as$qg=>$X){$x=bracket_escape($qg,true);$n=idx($o,$x);if(!$n){$Em=false;break
3;}$O[idf_escape($x)]=(preg_match('~char|text~',$n["type"])||$X!=""?adminer()->processInput($n,$X):"NULL");$M[$qg]=$x;}$yk=where($Z,$o);if(!driver()->update($S,$O," WHERE $yk",0," ")){$Em=false;break
2;}$ra+=connection()->affected_rows;$e=[];foreach($M
as$x)$e[]=idf_escape($x);$ho=driver()->select($S,$e,[$yk],$e);$fi=($ho?$ho->fetch_row():[]);$lg=0;foreach($M
as$qg=>$x){$n=$o[$x];$Cm=['type'=>(preg_match('~binary~',$n["type"])?'blob':$n["type"])];$lb["val[$Pm][$u][$qg]"]=select_value(idx($fi,$lg++),"",$Cm,null);}}}if($Wa&&$Em)$Em=driver()->commit();queries_redirect(null,lang_format(['%d item has been affected.','%d items have been affected.'],$ra),$Em);if($Wa&&!$Em)driver()->rollback();page_headers();page_messages($m);foreach($lb
as$B=>$X)echo"<div data-name='".h($B)."' hidden>$X</div>\n";exit;}restart_session();$pf=&get_session("queries");$of=&$pf[DB];if(!$m&&$_POST["clear"]){$of=[];redirect(remove_from_uri("history"));}stop_session();$pa=get_settings("adminer_import");if($_POST&&$pa)save_settings($pa,"adminer_import");page_header((isset($_GET["import"])?'Import':'SQL command'),$m);$Cd=0;function
query_error_line($ln,$_i,$G,$Pg){return
substr_count(substr($ln,0,$_i),"\n")+($Pg?:substr_count(substr($G,0,strspn($G," \t\r\n")),"\n")+1);}if(!$m&&$_POST&&!(isset($_GET["import"])&&adminer()->importProcess())){$Ic=driver()->delimiter;$_e=false;$p="";if(!isset($_GET["import"]))$G=$_POST["query"];elseif($_POST["webfile"]){$om=adminer()->importServerPath();$om=(file_exists($om)?$om:"compress.zlib://$om.gz");$p=basename($om);$_e=@fopen($om,"rb");$G=($_e?fread($_e,1e6):false);}else{$G=get_file("sql_file",true,$Ic);$p=implode(", ",(array)$_FILES["sql_file"]["name"]);}if(is_string($G)){if(($rh=ini_bytes("memory_limit"))!="-1")ini_set("memory_limit",max($rh,strval(2*strlen($G)+memory_get_usage()+8e6)));if($G!=""&&strlen($G)<1e6){$sk=$G.(preg_match("~$Ic\\s*\$~",$G)?"":$Ic);if(!$of||first(end($of))!=$sk){restart_session();$of[]=[$sk,time()];set_session("queries",$pf);stop_session();}}$_i=0;$wk=0;$ud=true;$hc=false;$yh=false;$h=connect();if($h&&DB!=""){$h->select_db(DB);if($_GET["ns"]!="")set_schema($_GET["ns"],$h);}$Lb=0;$Ed=[];$Ak=driver()->quoteStart();$An=microtime(true);while($G!=""){if(!$_i&&preg_match("~^$km*+DELIMITER\\s+(\\S+)~i",$G,$A)){$Ic=preg_quote($A[1]);$G=substr($G,strlen($A[0]));$wk+=strlen($A[0]);}elseif(!$_i&&JUSH=='pgsql'&&preg_match("~^($km*+COPY\\s+)[^;]+\\s+FROM\\s+stdin;~i",$G,$A)){$Ic="\n\\\\\\.\r?\n";$hc=true;$_i=strlen($A[0]);}elseif(!$_i&&JUSH=='pgsql'&&preg_match("~^$km*+\\\\connect[ \t][^\n]*~",$G,$A)){$Ic="\n";$yh=true;$_i=strlen($A[0]);}else{preg_match("($Ic\\s*|$Ak|\$)",$G,$A,PREG_OFFSET_CAPTURE,$_i);list($ye,$F)=$A[0];if(!$ye&&$_e&&!feof($_e))$G
.=fread($_e,1e5);else{if(!$ye&&rtrim($G)=="")break;$_i=$F+strlen($ye);if($ye&&!preg_match("(^$Ic)",$ye)){$_k=driver()->quoteEnd($ye);while(preg_match("($_k|\$)s",$G,$A,PREG_OFFSET_CAPTURE,$_i)){$nl=$A[0][0];if(!$nl&&$_e&&!feof($_e))$G
.=fread($_e,1e5);else{$_i=$A[0][1]+strlen($nl);if(!$A[1])break;}}}else{$sk=substr($G,0,$F+($hc?3:0));$G=substr($G,$_i);$tk=$wk;$wk+=$_i;$_i=0;if($hc||$yh){$Ic=driver()->delimiter;$hc=false;$yh=false;}$Db="<code class='jush-".JUSH."'>".adminer()->sqlCommandQuery($sk)."</code>";if(preg_match("~^$km*+\$~",$sk)){echo($_POST["only_errors"]?"":"<pre>$Db</pre>\n");continue;}$ud=false;$Lb++;$jk="<pre id='sql-$Lb'>$Db</pre>\n";if(JUSH=="sqlite"&&preg_match($tm,$sk,$A)!==0){echo$jk,"<p class='error'>".sprintf('%s queries are not supported.',preg_match('~ATTACH~i',$A[1])?'ATTACH':'VACUUM INTO')."\n";$Ed[]=" <a href='#sql-$Lb'>$Lb</a>";if(!$Cd&&!isset($_GET["import"]))$Cd=query_error_line($_POST["query"],$tk,$sk,0);if($_POST["error_stops"])break;}else{if(!$_POST["only_errors"]){echo$jk;ob_flush();flush();}$P=microtime(true);if(JUSH=="pgsql"&&preg_match("~^$km*+\\\\connect\\s+(\"(?:[^\"]|\"\")+\"|[^\\s\";]+)\\s*;*\\s*\$~",$sk,$A)){$k=idf_unescape($A[1]);if(connection()->select_db($k)){if($h)$h->select_db($k);echo($_POST["only_errors"]?"":"<p class='message'>".'Database'.": ".h($k)." <span class='time'>(".format_time($P).")</span>\n");continue;}}elseif(connection()->multi_query($sk)&&$h&&preg_match("~^$km*+USE\\b~i",$sk))$h->query($sk);do{$H=connection()->store_result();if(connection()->error){echo($_POST["only_errors"]?$jk:""),"<p class='error'>".'Error in query'.(connection()->errno?" (".connection()->errno.")":"").": ".adminer()->error()."\n";$Ed[]=" <a href='#sql-$Lb'>$Lb</a>";if(!$Cd&&!isset($_GET["import"]))$Cd=query_error_line($_POST["query"],$tk,$sk,driver()->errorLine($sk));if($_POST["error_stops"])break
2;}else{$_=ME."sql=".url_escape(trim($sk));$pn=" <span class='time'>(".format_time($P).")</span>".(strlen($_)<adminer()->sqlUrlLength()-100?" <a href='".h($_)."'>".'Edit'."</a>":"");$ra=connection()->affected_rows;$Jo=($_POST["only_errors"]?"":driver()->warnings());$Ko="warnings-$Lb";if($Jo)$pn
.=", <a href='#$Ko' class='toggle'>".'Warnings'."</a>";$Pd="";$Qd="explain-$Lb";if(is_object($H)){$z=$_POST["limit"];$ri=$z;$ld=!$_POST["only_errors"];if($ld)echo"<form method='post'>\n";$bj=print_select_result($H,$h,[],$ri,$ld);if(!$_POST["only_errors"]){$ri=max($H->num_rows,$ri);echo"<p class='sql-footer'>".($ri?($z&&$ri>$z?sprintf('%d / ',$z):"").lang_format(['%d row','%d rows'],$ri):""),$pn;if($h&&preg_match("~^($km|\\()*+SELECT\\b~i",$sk)&&($Pd=adminer()->explain($h,$sk,$bj))!="")echo", <a href='#$Qd' class='toggle'>Explain</a>";if($ld)echo", <input type='submit' name='save' value='".'Save'."' class='jsonly' disabled"." title='".'Ctrl+click on a value to modify it.'."'".on('click','sqlSave','Saving…').">";$t="export-$Lb";echo", <a href='#$t' class='toggle'>".'Export'."</a><span id='$t' class='hidden'>: ".html_select("output",adminer()->dumpOutput(),$pa["output"])." ".html_select("format",adminer()->dumpFormat(),$pa["format"]).input_hidden("query",$sk)."<input type='submit' name='export' value='".'Export'."'".($z?"":on('click','sqlExport')).">".input_token()."</span>\n"."</form>\n";}}else{if(preg_match("~^$km*+(CREATE|DROP|ALTER)$km++(DATABASE|SCHEMA)\\b~i",$sk)){restart_session();set_session("dbs",null);stop_session();}if(!$_POST["only_errors"])echo"<p class='message' title='".h(connection()->info)."'>".lang_format(['Query executed OK, %d row affected.','Query executed OK, %d rows affected.'],$ra)."$pn\n";}echo($Jo?"<div id='$Ko' class='hidden'>\n$Jo</div>\n":""),($Pd!=""?"<div id='$Qd' class='hidden explain'>\n$Pd</div>\n":"");}$P=microtime(true);}while(connection()->next_result());}}}}}if($ud)echo"<p class='message'>".'No commands to execute.'."\n";else{$Ef=connection()->inTransaction();driver()->rollback();if($Ef)echo"<pre><code class='jush-".JUSH."'>ROLLBACK".(JUSH=="mssql"?" TRANSACTION":"")." -- Adminer</code></pre>\n";if($_POST["only_errors"])echo"<p class='message'>".($p!=""?"<b>".h($p).":</b> ":"").lang_format(['%d query executed OK.','%d queries executed OK.'],$Lb-count($Ed))," <span class='time'>(".format_time($An).")</span>\n";elseif($Ed&&$Lb>1)echo"<p class='error'>".'Error in query'.": ".implode("",$Ed)."\n";}}else
echo"<p class='error'>".upload_error($G)."\n";}echo'
<form method="post" enctype="multipart/form-data" id="form"';$io="";if(!isset($_GET["import"]))echo
on('submit','sqlSubmit',remove_from_uri("sql|limit|error_stops|only_errors|history"),adminer()->sqlUrlLength());else
echo
on_upload_progress($io);echo'>
';$Md="<input type='submit' value='".'Execute'."' title='Ctrl+Enter'>";if(!isset($_GET["import"])){$sk=$_GET["sql"];if($_POST)$sk=$_POST["query"];elseif($_GET["history"]=="all")$sk=$of;elseif($_GET["history"]!="")$sk=idx($of[$_GET["history"]],0);echo"<p>";textarea("query",$sk,20,80,JUSH,$Cd,"title");echo($_POST?"":script("qs('textarea').focus();")),"<p>";adminer()->sqlPrintAfter();echo"$Md\n","<label>".'Limit rows'.": <input type='number' name='limit' class='size' value='".h($_POST?$_POST["limit"]:$_GET["limit"])."'></label>\n";}else{$Ve=(extension_loaded("zlib")?"[.gz]":"");echo"<fieldset><legend>".'File upload'."</legend><div>",($io?input_hidden(ini_get("session.upload_progress.name"),$io):""),"<label for='sql-file'>SQL$Ve</label>: ".file_input(" name='sql_file[]' id='sql-file' multiple","\n$Md"),($io?" <progress class='jsonly hidden' max='1' value='0'></progress>":""),"</div></fieldset>\n";$Bf=adminer()->importServerPath();if($Bf)echo"<fieldset><legend>".'From server'."</legend><div>",sprintf('Webserver file %s',"<code>".h($Bf)."$Ve</code>")," <input type='submit' name='webfile' value='".'Run file'."'>","</div></fieldset>\n";adminer()->importPrint();echo"<p>";}echo
checkbox("error_stops",1,($_POST?$_POST["error_stops"]:isset($_GET["import"])||$_GET["error_stops"]),'Stop on error')."\n",checkbox("only_errors",1,($_POST?$_POST["only_errors"]:isset($_GET["import"])||$_GET["only_errors"]),'Show only errors')."\n",input_token();if(!isset($_GET["import"])&&$of){print_fieldset("history",'History',$_GET["history"]!="");for($X=end($of);$X;$X=prev($of)){$x=key($of);list($sk,$pn,$qd)=$X;$t="history-$x";echo'<div><a href="'.h(ME."sql=&history=$x")."\" class='hover' id='$t' aria-labelledby='$t $t-query'>".'Edit'."</a>"." <span class='time' title='".@date('Y-m-d',$pn)."'>".@date("H:i:s",$pn)."</span>"." <code class='sql jush-".JUSH."' id='$t-query'>".shorten_utf8(preg_replace('~\s+~',' ',ltrim(preg_replace("~^(?:$Qg).*~m",'',$sk))),80,"</code>").($qd?" <span class='time'>($qd)</span>":"")."</div>\n";}echo"<input type='submit' name='clear' value='".'Clear'."'>\n","<a href='".h(ME."sql=&history=all")."'>".'Edit all'."</a>\n","</div></fieldset>\n";}echo'</form>
';}elseif(isset($_GET["edit"])){$a=$_GET["edit"];$o=fields($a);$Z=(isset($_GET["select"])?($_POST["check"]&&count($_POST["check"])==1?where_check($_POST["check"][0],$o):""):where($_GET,$o));$fo=(isset($_GET["select"])?$_POST["edit"]:$Z);foreach($o
as$B=>$n){if((!$fo&&!isset($n["privileges"]["insert"]))||adminer()->fieldName($n)=="")unset($o[$B]);}if($_POST&&!$m&&!isset($_GET["select"])){$Vg=relative_uri((string)$_POST["referer"]);if($_POST["insert"])$Vg=($fo?null:relative_uri());elseif(!preg_match('~^.+&select=.+$~',$Vg))$Vg=ME."select=".url_escape($a);$w=indexes($a);$Yn=unique_array($_GET["where"],$w);$yk="\nWHERE $Z";if(isset($_POST["delete"]))queries_redirect($Vg,'Item has been deleted.',driver()->delete($a,$yk,$Yn?0:1));else{$O=[];foreach($o
as$B=>$n){$X=process_input($n);if($X!==false&&$X!==null)$O[idf_escape($B)]=$X;}if($fo){if(!$O)redirect($Vg);queries_redirect($Vg,'Item has been updated.',driver()->update($a,$O,$yk,$Yn?0:1));if(is_ajax()){page_headers();page_messages($m);exit;}}else{$H=driver()->insert($a,$O);$Fg=($H?last_id($H):0);queries_redirect($Vg,sprintf('Item%s has been inserted.',($Fg?" $Fg":"")),$H);}}}$J=null;$G="";$pn="";if($Z){$M=[];$Bl=["*"];foreach($o
as$B=>$n){if(isset($n["privileges"]["select"])){$Fa=($_POST["clone"]&&$n["auto_increment"]?"''":convert_field($n));$d=($Fa?"$Fa AS ":"").idf_escape($B);$M[]=$d;if($Fa)$Bl[]=$d;}}$J=[];if(!support("table")){$M=["*"];$Bl=$M;}if($M){$P=microtime(true);$H=driver()->select($a,$M,[$Z],$M,[],(isset($_GET["select"])?2:1));$G=str_replace("SELECT ".implode(", ",$M),"SELECT ".implode(", ",$Bl),driver()->query);$pn=format_time($P);if(!$H)$m=adminer()->error();else{$J=$H->fetch_assoc();if(!$J)$J=false;}if(isset($_GET["select"])&&(!$J||$H->fetch_assoc()))$J=null;}}if(!$o&&driver()->primary!=""){if(!$Z){$H=driver()->select($a,["*"],[],["*"]);$J=($H?$H->fetch_assoc():false);if(!$J)$J=[driver()->primary=>""];}if($J){foreach($J
as$x=>$X){if(!$Z)$J[$x]=null;$o[$x]=["field"=>$x,"null"=>($x!=driver()->primary),"auto_increment"=>($x==driver()->primary)];}}}if($_POST["save"]){$Xj=[];foreach((array)$_POST["fields"]as$x=>$X)$Xj[bracket_escape($x,true)]=$X;$J=$Xj+($J?$J:[]);}edit_form($a,$o,$J,$fo,$m,$G,$pn);}elseif(isset($_GET["create"])){function
referencable_primary($El){$I=[];foreach(table_status('',true)as$Tm=>$S){if($Tm!=$El&&!$S["dependent"]&&fk_support($S)){foreach(fields($Tm)as$n){if($n["primary"]){if($I[$Tm]){unset($I[$Tm]);break;}$I[$Tm]=$n;}}}}return$I;}$a=$_GET["create"];$_j=driver()->partitionBy;$Ej=($_j&&$a!=""?driver()->partitionsInfo($a):[]);$Ik=referencable_primary($a);$we=[];foreach($Ik
as$Tm=>$n)$we[str_replace("`","``",$Tm)."`".str_replace("`","``",$n["field"])]=$Tm;$fj=[];$T=[];$ni=false;if($a!=""){$fj=fields($a);$T=table_status1($a);$ni=(count($T)<2);}$za=($a==""||driver()->supportsAlterTable($T));$J=$_POST;$J["fields"]=(array)$J["fields"];if($J["auto_increment_col"])$J["fields"][$J["auto_increment_col"]]["auto_increment"]=true;if($_POST&&!$m)save_settings(["comments"=>$_POST["comments"],"defaults"=>$_POST["defaults"]]);if($_POST&&!process_fields($J["fields"])&&!$m){if($_POST["drop"])queries_redirect(substr(ME,0,-1),'Table has been dropped.',drop_tables([$a]));else{$o=[];$xa=[];$mo=false;$ue=[];$ej=reset($fj);$ta=" FIRST";foreach($J["fields"]as$n){$q=$we[$n["type"]];$Pn=($q!==null?$Ik[$q]:$n);if($n["field"]!=""){if(!$n["generated"])$n["default"]=null;$n["default_sql"]=($n["generated"]=="DEFAULT SQL");$ok=process_field($n,$Pn);$xa[]=[$n["orig"],$ok,$ta];if(!$ej||$ok!==process_field($ej,$ej)){$o[]=[$n["orig"],$ok,$ta];if($n["orig"]!=""||$ta||(JUSH=="sqlite"&&$n["comment"]!=""))$mo=true;}if($q!==null)$ue[idf_escape($n["field"])]=($a!=""&&JUSH!="sqlite"?"ADD":" ").format_foreign_key(['table'=>$we[$n["type"]],'source'=>[$n["field"]],'target'=>[$Pn["field"]],'on_delete'=>$n["on_delete"],],object_name("FOREIGN",trim($J["name"]),[$n["field"]]));$ta=" AFTER ".idf_escape($n["field"]);}elseif($n["orig"]!=""){$mo=true;$o[]=[$n["orig"]];}if($n["orig"]!=""){$ej=next($fj);if(!$ej)$ta="";}}$Cj=[];if(in_array($J["partition_by"],$_j)){foreach($J
as$x=>$X){if(preg_match('~^partition~',$x))$Cj[$x]=$X;}foreach($Cj["partition_names"]as$x=>$B){if($B==""){unset($Cj["partition_names"][$x]);unset($Cj["partition_values"][$x]);}}$Cj["partition_names"]=array_values($Cj["partition_names"]);$Cj["partition_values"]=array_values($Cj["partition_values"]);if($Cj==$Ej)$Cj=[];}elseif(preg_match("~partitioned~",$T["Create_options"]))$Cj=null;$th='Table has been altered.';if($a==""){cookie("adminer_engine",$J["Engine"]);$th='Table has been created.';}$B=trim($J["name"]);$Vg=ME.(support("table")?"table=":"select=").url_escape($B);$f=($J["Comment"]!=$T["Comment"]?$J["Comment"]:null);$xd=($J["Engine"]&&$J["Engine"]!=$T["Engine"]?$J["Engine"]:"");$H=alter_table($a,$B,(JUSH=="sqlite"&&($mo||$ue||$f!==null||$xd)?$xa:$o),$ue,$f,$xd,($J["Collation"]&&$J["Collation"]!=$T["Collation"]?$J["Collation"]:""),($J["Auto_increment"]!=""?number($J["Auto_increment"]):""),$Cj);if($H&&!Queries::$queries&&$a!=""&&!$o&&!$ue)redirect($Vg);queries_redirect($Vg,$th,$H);}}$ym=($a!=""?"alter":"create");page_header(($a!=""?'Alter table':'Create table'),$m,["table"=>$a],h($a),$ni,doc_link(['sql'=>"$ym-table.html",'mariadb'=>($a!=""?"$ym-table":""),'pgsql'=>"sql-$ym"."table.html",'cockroach'=>"$ym-table",'mssql'=>"t-sql/statements/$ym-table-transact-sql",'sqlite'=>"lang_{$ym}table.html",'oracle'=>"sqlrf/".strtoupper($ym)."-TABLE.html",]));if(!$_POST){$Tn=driver()->types();$J=["Engine"=>$_COOKIE["adminer_engine"],"fields"=>[["field"=>"","type"=>(isset($Tn["int"])?"int":(isset($Tn["integer"])?"integer":"")),"on_update"=>""]],"partition_names"=>[""],];if($a!=""){$J=$T;$J["name"]=$a;$J["fields"]=[];if(!$_GET["auto_increment"])$J["Auto_increment"]="";foreach($fj
as$n){if($n["generated"])$n["default"]=ltrim($n["default"]);$n["generated"]=$n["generated"]?:(isset($n["default"])?($n["default_sql"]?"DEFAULT SQL":"DEFAULT"):"");$J["fields"][]=$n;}if($_j){$J+=$Ej;$J["partition_names"][]="";$J["partition_values"][]="";}}}$Hb=flat_collations();$yd=driver()->engines();foreach($yd
as$xd){if(!strcasecmp($xd,$J["Engine"])){$J["Engine"]=$xd;break;}}$eh=max_input_vars(13,20);if($eh){$lf=(count($J["fields"])>$eh?"":" hidden");echo"<p".($lf?" id='max-fields' data-columns='$eh'":"")." class='error$lf'>".max_input_vars_error()."\n";}echo'
<form method="post" id="form">
<p>
';if(support("columns")||$a==""){echo'Table name'.": <input name='name'".($a==""&&!$_POST?" autofocus":"")." data-maxlength='64' value='".h($J["name"])."' autocapitalize='off'>\n",(!$za?h($T["Engine"])."\n":($yd?html_select("Engine",[""=>"(".'engine'.")"]+$yd,$J["Engine"],on('change','helpClose').on_help_value())."\n":""));if($Hb)echo"<datalist id='collations'>".optionlist($Hb)."</datalist>\n",(preg_match("~sqlite|mssql~",JUSH)?"":"<input list='collations' name='Collation' value='".h($J["Collation"])."' placeholder='(".'collation'.")'>\n");echo"<input type='submit' value='".'Save'."'>\n";}if(support("columns")&&$za){echo"<div class='scrollable'>\n","<table id='edit-fields' class='nowrap'>\n";edit_fields($J["fields"],$Hb,"TABLE",$we);echo"</table>\n",script("editFields();"),"</div>\n<p>\n",'Auto Increment'.": <input type='number' name='Auto_increment' class='size' value='".h($J["Auto_increment"])."'>\n",checkbox("defaults",1,($_POST?$_POST["defaults"]:get_setting("defaults")),'Default values',on('click','columnShowClick',6),"jsonly");$Ob=($_POST?$_POST["comments"]:get_setting("comments"));if(support("comment")){echo
checkbox("comments",1,$Ob,'Comment',on('click','editingCommentsClick',true),"jsonly").' ';$c=" name='Comment' data-maxlength='".(min_version(5.5)?2048:60)."'".($Ob?"":" class='hidden'");echo
adminer()->commentInput('TABLE',$c,$J["Comment"]);}echo'<p>
<input type=\'submit\' value=\'Save\'>
';}echo'
';if($a!="")echo'<input type=\'submit\' name=\'drop\' value=\'Drop\'',confirm(sprintf('Drop %s?',$a)),'>
';if($_j&&(JUSH=='sql'||$a=="")){$Aj=preg_match('~RANGE|LIST~',$J["partition_by"]);print_fieldset("partition",'Partition by',$J["partition_by"]);echo"<p>".html_select("partition_by",array_merge([""],$_j),$J["partition_by"],on('change','partitionByChange').on_help_value('.','PARTITION BY $&'))."\n","(<input name='partition' value='".h($J["partition"])."'>)\n",'Partitions'.": <input type='number' name='partitions' class='size".($Aj||!$J["partition_by"]?" hidden":"")."' value='".h($J["partitions"])."'>\n","<table id='partition-table'".($Aj?"":" class='hidden'").">\n","<thead><tr><th>".'Partition name'."<th>".'Values'."<tbody>\n";foreach($J["partition_names"]as$x=>$X)echo'<tr>','<td><input name="partition_names[]" value="'.h($X).'" autocapitalize="off"'.($x==count($J["partition_names"])-1?on('input','partitionNameChange'):'').'>','<td><input name="partition_values[]" value="'.h(idx($J["partition_values"],$x)).'">';echo"</table>\n</div></fieldset>\n";}echo
input_token(),'</form>
';}elseif(isset($_GET["indexes"])){$a=$_GET["indexes"];$Kf=["PRIMARY","UNIQUE","INDEX"];$T=table_status1($a,true);$Hf=driver()->indexAlgorithms($T);if(preg_match('~MyISAM|M?aria'.(min_version(5.6,'10.0.5')?'|InnoDB':'').'~i',$T["Engine"]))$Kf[]="FULLTEXT";if(preg_match('~MyISAM|M?aria'.(min_version(5.7,'10.2.2')?'|InnoDB':'').'~i',$T["Engine"]))$Kf[]="SPATIAL";if(min_version('',11.7)&&preg_match('~MyISAM|InnoDB~i',$T["Engine"]))$Kf[]="VECTOR";$w=indexes($a);$o=fields($a);$hk=[];if(JUSH=="mongo"){$hk=$w["_id_"];unset($Kf[0]);unset($w["_id_"]);}$J=$_POST;if($J)save_settings(["index_options"=>$J["options"]]);if($_POST&&!$m&&!$_POST["add"]&&!$_POST["drop_col"]){$b=[];foreach($J["indexes"]as$v){$B=$v["name"];if(in_array($v["type"],$Kf)){$e=[];$Mg=[];$Mc=[];$Oi=[];$If=(support("partial_indexes")?$v["partial"]:"");$Gf=(in_array($v["algorithm"],$Hf)?$v["algorithm"]:"");$O=[];ksort($v["columns"]);foreach($v["columns"]as$x=>$d){if($d!=""){$y=idx($v["lengths"],$x);$Kc=idx($v["descs"],$x);$Ni=idx($v["opclasses"],$x);$O[]=($o[$d]?idf_escape($d):$d).($y?"(".(+$y).")":"").($Ni!=""?" ".idf_escape($Ni):"").($Kc?" DESC":"");$e[]=$d;$Mg[]=($y?:null);$Mc[]=$Kc;$Oi[]="$Ni";}}$Nd=$w[$B];if($Nd){ksort($Nd["columns"]);ksort($Nd["lengths"]);ksort($Nd["descs"]);if($v["type"]==$Nd["type"]&&array_values($Nd["columns"])===$e&&(!$Nd["lengths"]||array_values($Nd["lengths"])===$Mg)&&array_values($Nd["descs"])===$Mc&&(!$Nd["opclasses"]||array_values($Nd["opclasses"])===$Oi)&&$Nd["partial"]==$If&&(!$Hf||$Nd["algorithm"]==$Gf)&&!$Nd["invalid"]){unset($w[$B]);continue;}}if($e)$b[]=[$v["type"],$B,$O,$Gf,$If];}}foreach($w
as$B=>$Nd)$b[]=[$Nd["type"],$B,"DROP"];if(!$b)redirect(ME."table=".url_escape($a));queries_redirect(ME."table=".url_escape($a),'Indexes have been altered.',alter_indexes($a,$b));}page_header('Indexes',$m,["table"=>$a],h($a),false,doc_link(['sql'=>"create-index.html",'pgsql'=>"sql-createindex.html",'cockroach'=>"create-index",'mssql'=>"t-sql/statements/create-index-transact-sql",'sqlite'=>"lang_createindex.html",'oracle'=>"sqlrf/CREATE-INDEX.html",]));$fe=array_keys($o);if($_POST["add"]){foreach($J["indexes"]as$x=>$v){if($v["columns"][count($v["columns"])]!="")$J["indexes"][$x]["columns"][]="";}$v=end($J["indexes"]);if($v["type"]||array_filter($v["columns"],'strlen'))$J["indexes"][]=["columns"=>[1=>""]];}if(!$J){foreach($w
as$x=>$v){$w[$x]["name"]=$x;$w[$x]["columns"][]="";}$w[]=["columns"=>[1=>""]];$J["indexes"]=$w;}$Mg=(JUSH=="sql"||JUSH=="mssql");$Oi=driver()->indexOpclasses();$Zl=($_POST?$_POST["options"]:get_setting("index_options"));$Th=[];foreach($Kf
as$V)$Th[$V]=str_replace("{table}",$a,adminer()->namePattern($V));echo'
<form method="post">
<div class="scrollable">
<table class="nowrap odds">
<thead><tr>
<th id="label-type">Index Type
';$_f=" class='idxopts".($Zl?"":" hidden")."'";if($Hf)echo"<th id='label-algorithm'$_f>".'Algorithm'.doc_link(['sql'=>'create-index.html#create-index-storage-engine-index-types','mariadb'=>'storage-engine-index-types/','pgsql'=>'indexes-types.html','cockroach'=>'create-index#parameters',]);echo'<th><input type="submit" hidden>','Columns'.($Mg?"<span$_f> (".'length'.")</span>":"");if($Mg||support("descidx"))echo
checkbox("options",1,$Zl,'Options',on('click','indexOptionsShow'),"jsonly")."\n";echo'<th id="label-name">Name
';if(support("partial_indexes"))echo"<th id='label-condition'$_f>".'Condition';echo'<td><noscript>',icon("plus","add[0]","+",'Add next'),'</noscript>
<tbody>
';if($hk){echo"<tr><td>PRIMARY<td>";foreach($hk["columns"]as$x=>$d)echo
select_input(" disabled",array_combine($fe,$fe),$d),"<label><input disabled type='checkbox'>".'descending'."</label> ";echo"<td><td>\n";}$lg=1;foreach($J["indexes"]as$v){if(!$_POST["drop_col"]||$lg!=key($_POST["drop_col"])){echo"<tr><td>".html_select("indexes[$lg][type]",[-1=>""]+$Kf,$v["type"],on('change','indexesChangeType',$Th),"label-type");if($Hf)echo"<td$_f>".html_select("indexes[$lg][algorithm]",array_merge([""],$Hf),$v['algorithm'],"","label-algorithm");echo"<td>";ksort($v["columns"]);$s=1;foreach($v["columns"]as$x=>$d){echo"<span>".select_input(" name='indexes[$lg][columns][$s]' title='".'Column'."'".on('change','indexesChangeColumn',$Th),($o&&($d==""||$o[$d])?array_combine($fe,$fe):[]),$d)," <span$_f>",($Mg?"<input type='number' name='indexes[$lg][lengths][$s]' class='size' value='".h(idx($v["lengths"],$x))."' title='".'Length'."'>":"");if($Oi){$Ni=idx($v["opclasses"],$x);echo
html_select("indexes[$lg][opclasses][$s]",[""=>"(".'operator class'.")"]+array_combine($Oi,$Oi)+($Ni!=""?[$Ni=>$Ni]:[]),$Ni),doc_link(['pgsql'=>'indexes-opclass.html']);}echo(support("descidx")?checkbox("indexes[$lg][descs][$s]",1,idx($v["descs"],$x),'descending'):""),"<br>","</span></span>";$s++;}echo"<td><input name='indexes[$lg][name]' value='".h($v["name"])."' autocapitalize='off' aria-labelledby='label-name'>\n";if(support("partial_indexes"))echo"<td$_f><input name='indexes[$lg][partial]' value='".h($v["partial"])."' autocapitalize='off' aria-labelledby='label-condition'>\n";echo"<td>".icon("cross","drop_col[$lg]","x",'Remove',on('click','editingRemoveRow','indexes$1[type]')),(idx($w[$v["name"]],"invalid")?" <span class='error'>INVALID</span>":""),"\n";}$lg++;}echo'</table>
</div>
<p>
<input type=\'submit\' value=\'Save\'>
';if(support("concurrent_indexes"))echo
checkbox("concurrently",1,$_POST["concurrently"],"concurrently").doc_link(['pgsql'=>'sql-createindex.html#SQL-CREATEINDEX-CONCURRENTLY'])."\n";echo
input_token(),'</form>
';}elseif(isset($_GET["database"])){$J=$_POST;if($_POST&&!$m&&!$_POST["add"]){$B=trim($J["name"]);if($_POST["drop"]){$_GET["db"]="";queries_redirect(remove_from_uri("db|database"),'Database has been dropped.',drop_databases([DB]));}elseif($B!==DB){if(DB!=""){$_GET["db"]=$B;queries_redirect(preg_replace('~&db=[^&]*~','',ME)."db=".url_escape($B),'Database has been renamed.',rename_database($B,(string)$J["collation"]));}else{$j=explode("\n",str_replace("\r","",$B));$Em=true;$Dg="";foreach($j
as$k){if(count($j)==1||$k!=""){if(!create_database($k,(string)$J["collation"]))$Em=false;$Dg=$k;}}restart_session();set_session("dbs",null);queries_redirect(preg_replace('~&db=[^&]*~','',ME)."db=".url_escape($Dg),'Database has been created.',$Em);}}else{if(!$J["collation"])redirect(substr(ME,0,-1));query_redirect("ALTER DATABASE ".idf_escape($B).(preg_match('~^[a-z0-9_]+$~i',$J["collation"])?" COLLATE $J[collation]":""),substr(ME,0,-1),'Database has been altered.');}}$ym=(DB!=""?"alter":"create");page_header(DB!=""?'Alter database':'Create database',$m,[],h(DB),false,doc_link(['sql'=>"$ym-database.html",'mariadb'=>(DB!=""?"":"$ym-database"),'pgsql'=>"sql-$ym"."database.html",'cockroach'=>"$ym-database",'mssql'=>"t-sql/statements/$ym-database-transact-sql",'oracle'=>"sqlrf/".strtoupper($ym)."-USER.html",]));$Hb=collations();$B=DB;if($_POST)$B=$J["name"];elseif(DB!="")$J["collation"]=db_collation(DB,$Hb);elseif(JUSH=="sql"){foreach(get_vals("SHOW GRANTS")as$Le){if(preg_match('~ ON (`(([^\\\\`]|``|\\\\.)*)%`\.\*)?~',$Le,$A)&&$A[1]){$B=stripcslashes(idf_unescape("`$A[2]`"));break;}}}echo'
<form method="post">
<p>
',($_POST["add"]||strpos($B,"\n")?"<textarea autofocus name='name' rows='10' cols='40'>\n".h($B).'</textarea><br>':'<input name="name" autofocus value="'.h($B).'" data-maxlength="64" autocapitalize="off">')."\n",($Hb?"<datalist id='collations'>".optionlist(flat_collations())."</datalist>"."<input list='collations' name='collation' value='".h($J["collation"])."' placeholder='(".'collation'.")'>".doc_link(['sql'=>"charset-charsets.html",'mariadb'=>"supported-character-sets-and-collations/",'mssql'=>"relational-databases/system-functions/sys-fn-helpcollations-transact-sql",]):"")."\n",'<input type=\'submit\' value=\'Save\'>
';if(DB!="")echo"<input type='submit' name='drop' value='".'Drop'."'".confirm(sprintf('Drop %s?',DB)).">\n";elseif(!$_POST["add"]&&$_GET["db"]=="")echo
icon("plus","add[0]","+",'Add next')."\n";echo
input_token(),'</form>
';}elseif(isset($_GET["scheme"])){$J=$_POST;$f=(support("comment")&&$_GET["ns"]!=""?schema_comment($_GET["ns"]):"");if($_POST&&!$m){$_=preg_replace('~&ns=[^&]*~','',ME)."ns=";if($_POST["drop"])query_redirect("DROP SCHEMA ".idf_escape($_GET["ns"]),$_,'Schema has been dropped.');else{$B=trim($J["name"]);$_
.=url_escape($B);$ai=(support("comment")?$J["comment"]:$f);$H=true;$th='Schema has been altered.';if($_GET["ns"]==""){$H=queries("CREATE SCHEMA ".idf_escape($B));$th='Schema has been created.';}elseif($_GET["ns"]!=$B)$H=queries("ALTER SCHEMA ".idf_escape($_GET["ns"])." RENAME TO ".idf_escape($B));elseif($ai===$f)redirect($_);if($H&&$ai!==$f)$H=set_schema_comment($B,$ai);queries_redirect($_,$th,$H);}}$ym=($_GET["ns"]!=""?"alter":"create");page_header($_GET["ns"]!=""?'Alter schema':'Create schema',$m,[],"",false,doc_link(['pgsql'=>"sql-$ym"."schema.html",'cockroach'=>"$ym-schema",'mssql'=>"t-sql/statements/create-schema-transact-sql",]));if(!$J){$J["name"]=$_GET["ns"];$J["comment"]=$f;}echo'
<form method="post">
<p><input name="name" autofocus value="',h($J["name"]),'" autocapitalize="off">
<input type=\'submit\' value=\'Save\'>
';if($_GET["ns"]!="")echo"<input type='submit' name='drop' value='".'Drop'."'".confirm(sprintf('Drop %s?',$_GET["ns"])).">\n";echo(support("comment")?"<p>".'Comment'.": ".adminer()->commentInput('SCHEMA'," name='comment'",$J["comment"])."\n":""),input_token(),'</form>
';}elseif(isset($_GET["call"])){$ba=($_GET["name"]?:$_GET["call"]);$jl=(isset($_GET["callf"])?"FUNCTION":"PROCEDURE");$el=routine($_GET["call"],$jl);$ig=(idx($el["returns"],"type")=="trigger");page_header(($ig?'Triggers':'Call').": ".h($ba),$m,"#routines","",!$el,(isset($_GET["callf"])?"":doc_link(['sql'=>"call.html",'pgsql'=>"sql-call.html",'cockroach'=>"call",'mssql'=>"t-sql/language-elements/execute-transact-sql",])));$Cf=[];$lj=[];foreach($el["fields"]as$s=>$n){if(substr($n["inout"],-3)=="OUT"&&JUSH=='sql')$lj[$s]="@".idf_escape($n["field"])." AS ".idf_escape($n["field"]);if(!$n["inout"]||preg_match('~^(IN|OUTPUT)~',$n["inout"]))$Cf[]=$s;}if(!$m&&$_POST){$hb=[];foreach($el["fields"]as$x=>$n){$X="";if(in_array($x,$Cf)){$X=process_input($n);if($X===false)$X="''";if(isset($lj[$x]))connection()->query("SET @".idf_escape($n["field"])." = $X");}if(isset($lj[$x]))$hb[]="@".idf_escape($n["field"]);elseif(in_array($x,$Cf))$hb[]=$X;}$Da=implode(", ",$hb);$G=(isset($_GET["callf"])||JUSH!="mssql"?(isset($_GET["callf"])?"SELECT ":"CALL ").(idx($el["returns"],"type")=="record"?"* FROM ":"").table($ba)."($Da)":"EXEC ".table($ba).($Da!=""?" $Da":""));$P=microtime(true);$H=connection()->multi_query($G);$ra=connection()->affected_rows;echo
adminer()->selectQuery($G,$P,!$H);if(!$H)echo"<p class='error'>".adminer()->error()."\n";else{$h=connect();if($h)$h->select_db(DB);do{$H=connection()->store_result();if(is_object($H))print_select_result($H,$h);elseif(connection()->error)echo"<p class='error'>".adminer()->error()."\n";else
echo"<p class='message'>".lang_format(['Routine has been called, %d row affected.','Routine has been called, %d rows affected.'],$ra)." <span class='time'>".@date("H:i:s")."</span>\n";}while(connection()->next_result());if($lj)print_select_result(connection()->query("SELECT ".implode(", ",$lj)));}}if($ig){$Mn=driver()->routineTriggers($_GET["call"]);if($Mn){echo"<table>\n";foreach($Mn
as$s=>$J){$t="trigger-$s";$_=preg_replace('~&ns=[^&]*~',"&ns=".url_escape($J["ns"]),ME);echo"<tr><th id='$t'>".h($J["trigger"])."<td><a href='".h($_."table=".url_escape($J["table"])."#triggers")."'>".($J["ns"]!=$_GET["ns"]?"<b>".h($J["ns"])."</b>.":"").h($J["table"])."</a>"."<td class='hover'><a href='".h($_."trigger=".url_escape($J["table"])."&name=".url_escape($J["trigger"]))."'"." id='$t-alter' aria-labelledby='$t-alter $t'>".'Alter'."</a>\n";}echo"</table>\n";}}else{echo'<form method="post">
';if($Cf){echo"<table class='layout'>\n";foreach($Cf
as$x){$n=$el["fields"][$x];$B=$n["field"];echo"<tr><th id='label-field-$x'>".adminer()->fieldName($n);$Y=idx($_POST["fields"],$B);$r=idx($_POST["function"],$B,"");if($Y!=""){if($n["type"]=="set")$Y=implode(",",$Y);}$l=$n["default"];if(!$_POST&&$l!=""){$jb='(:::?[\w ]+)?';if(preg_match("~^N?('(?:[^'\\\\]|'')*')$jb\$~",$l,$A))$Y=idf_unescape($A[1]);elseif(preg_match("~^([-+]?[\\d.]+)$jb\$~",$l,$A))$Y=$A[1];elseif(preg_match("~^NULL$jb\$~i",$l))$r="NULL";else{$Y=$l;$r="SQL";}}input($n,$Y,$r,false,false,"label-field-$x");echo"\n";}echo"</table>\n";}echo'<p>
<input type=\'submit\' value=\'Call\'>
',input_token(),'</form>
';}echo'
',adminer()->commentValue($jl,$el['comment']);}elseif(isset($_GET["foreign"])){$a=$_GET["foreign"];$B=$_GET["name"];$J=$_POST;if($_POST&&!$m&&!$_POST["add"]&&!$_POST["change"]&&!$_POST["change-js"]){if(!$_POST["drop"]){$J["source"]=array_filter($J["source"],'strlen');ksort($J["source"]);$fn=[];foreach($J["source"]as$x=>$X)$fn[$x]=$J["target"][$x];$J["target"]=$fn;}$Wa=false;if(JUSH=="sqlite")$H=recreate_table($a,$a,[],[],[" $B"=>($J["drop"]?"":" ".format_foreign_key($J))]);else{$Xb=$J["constraint"];$b="ALTER TABLE ".table($a);$ed="$b DROP ".(JUSH=="sql"?"FOREIGN KEY ":"CONSTRAINT ").idf_escape($B?:'');if($J["drop"])$H=queries($ed);else{$ka=" ADD".format_foreign_key($J,$Xb);if($B=="")$H=queries($b.$ka);elseif(JUSH=="pgsql"||(JUSH=="sql"&&$Xb!=$B))$H=queries("$ed,$ka");else{$Wa=support("transaction_ddl")&&driver()->begin();$H=($Wa||idx(foreign_keys($a),$B)?queries($ed):true)&&queries($b.$ka)&&(!$Wa||driver()->commit());}}}queries_redirect(ME."table=".url_escape($a),($J["drop"]?'Foreign key has been dropped.':($B!=""?'Foreign key has been altered.':'Foreign key has been created.')),$H);if($Wa)driver()->rollback();if(!$J["drop"])$m='Source and target columns must have the same data type, there must be an index on the target columns and the referenced data must exist.';}$ni=false;if(!$_POST&&$B!=""){$we=foreign_keys($a);$J=idx($we,$B,[]);$ni=!$J;}$Sh=str_replace("{table}",$a,adminer()->namePattern("FOREIGN"));$Vh="^".str_replace('\{columns\}','.*',preg_quote($Sh))."$";page_header(($B!=""?'Alter foreign key':'Create foreign key'),$m,["table"=>$a],h($B!=""?$B:$a),$ni,doc_link(['sql'=>"innodb-foreign-key-constraints.html",'mariadb'=>"foreign-keys/",'pgsql'=>"sql-createtable.html#SQL-CREATETABLE-PARMS-REFERENCES",'cockroach'=>"foreign-key",'mssql'=>"t-sql/statements/create-table-transact-sql",'oracle'=>"sqlrf/constraint.html",]));if($_POST){ksort($J["source"]);if($_POST["change"]||$_POST["change-js"])$J["target"]=[];else$J["source"][]="";}elseif($B!=""){$J["source"][]="";$J["constraint"]=$B;}else{$J["table"]=$a;$J["source"]=[""];$J["constraint"]=str_replace("{columns}","",$Sh);}echo'
<form method="post">
';$im=array_keys(fields($a));if($J["db"]!="")connection()->select_db($J["db"]);$gj=null;if($J["ns"]!=""){$gj=get_schema();set_schema($J["ns"]);}$Hk=array_keys(array_filter(table_status('',true),function(array$T){return!$T["dependent"]&&fk_support($T);}));$fn=array_keys(fields(in_array($J["table"],$Hk)?$J["table"]:reset($Hk)));$c=on('change','foreignChange');echo"<p><label>".'Target table'.": ".html_select("table",$Hk,$J["table"],$c)."</label>\n";if(support("scheme")){$oi=($J["ns"]!=""?$J["ns"]:$_GET["ns"]);$ql=array_filter(adminer()->schemas(),function($L)use($oi){return!driver()->isSystem(DB,$L)||$L==$oi||$L==$_GET["ns"];});echo"<label>".'Schema'.": ".html_select("ns",$ql,$oi,$c)."</label>";if($gj!==null)set_schema($gj);}elseif(JUSH!="sqlite"){$Cl=($J["db"]!=""?$J["db"]:DB);$_c=[];foreach(adminer()->databases()as$k){if(!driver()->isSystem($k)||$k==$Cl||$k==DB)$_c[]=$k;}echo"<label>".'DB'.": ".html_select("db",$_c,$Cl,$c)."</label>";}if($J["db"]!="")connection()->select_db(DB);echo
input_hidden("change-js"),'<noscript><p><input type=\'submit\' name=\'change\' value=\'Change\'></noscript>
<table',on('change','foreignName',$Vh,$Sh),'>
<thead><tr><th id="label-source">Source<th id="label-target">Target<tbody>
';$lg=0;foreach($J["source"]as$x=>$X){echo"<tr>","<td>".html_select("source[".(+$x)."]",[-1=>""]+$im,$X,($lg==count($J["source"])-1?on('change','foreignAddRow'):""),"label-source"),"<td>".html_select("target[".(+$x)."]",$fn,idx($J["target"],$x),"","label-target");$lg++;}echo'</table>
<p>
<label>ON DELETE: ',html_select("on_delete",[-1=>""]+explode("|",driver()->onActions),$J["on_delete"]),'</label>
<label>ON UPDATE: ',html_select("on_update",[-1=>""]+explode("|",driver()->onActions),$J["on_update"]),'</label>
',(support("deferrable")?html_select("deferrable",['NOT DEFERRABLE','DEFERRABLE','DEFERRABLE INITIALLY DEFERRED'],$J["deferrable"]):''),'<p>
<input type=\'submit\' value=\'Save\'>
<noscript><p><input type=\'submit\' name=\'add\' value=\'Add column\'></noscript>
';if($B!="")echo'<input type=\'submit\' name=\'drop\' value=\'Drop\'',confirm(sprintf('Drop %s?',$B)),'>
';if(JUSH!="sqlite"){print_fieldset("options",'Options',$J["constraint"]!=$B&&!preg_match("($Vh)",$J["constraint"]));echo"<label>".'Name'.": <input name='constraint' value='".h($J["constraint"])."' autocapitalize='off'></label>\n","</div></fieldset>\n";}echo
input_token(),'</form>
';}elseif(isset($_GET["view"])){$a=$_GET["view"];$J=$_POST;$hj="VIEW";if(JUSH=="pgsql"&&$a!=""){$Q=table_status1($a);$hj=strtoupper($Q["Engine"]);}if($_POST&&!$m){$B=trim($J["name"]);$Fa=" AS\n$J[select]";$Vg=ME."table=".url_escape($B);$th='View has been altered.';$V=($_POST["materialized"]?"MATERIALIZED VIEW":"VIEW");if(!$_POST["drop"]&&$a==$B&&JUSH!="sqlite"&&$V=="VIEW"&&$hj=="VIEW")query_redirect((JUSH=="mssql"?"ALTER":"CREATE OR REPLACE")." VIEW ".table($B).$Fa,$Vg,$th);else{$jn="adminer_".uniqid();drop_create("DROP $hj ".table($a),"CREATE $V ".table($B).$Fa,"DROP $V ".table($B),"CREATE $V ".table($jn).$Fa,"DROP $V ".table($jn),($_POST["drop"]?substr(ME,0,-1):$Vg),'View has been dropped.',$th,'View has been created.',$a,$B);}}$ni=false;if(!$_POST&&$a!=""){$J=view($a);$ni=!$J["select"];$J["name"]=$a;$J["materialized"]=($hj!="VIEW");if(!$m)$m=adminer()->error();}page_header(($a!=""?'Alter view':'Create view'),$m,["table"=>$a],h($a),$ni,doc_link(['sql'=>"create-view.html",'pgsql'=>"sql-createview.html",'cockroach'=>"create-view",'mssql'=>"t-sql/statements/create-view-transact-sql",'sqlite'=>"lang_createview.html",'oracle'=>"sqlrf/CREATE-VIEW.html",]));echo'
<form method="post">
<p>Name: <input name="name" value="',h($J["name"]),'" data-maxlength="64" autocapitalize="off">
',(support("materializedview")?" ".checkbox("materialized",1,$J["materialized"],'Materialized view'):""),'<p>';textarea("select",$J["select"]);echo'<p>
<input type=\'submit\' value=\'Save\'>
';if($a!="")echo'<input type=\'submit\' name=\'drop\' value=\'Drop\'',confirm(sprintf('Drop %s?',$a)),'>
';echo
input_token(),'</form>
';}elseif(isset($_GET["event"])){$aa=$_GET["event"];$Yf=["YEAR","QUARTER","MONTH","DAY","HOUR","MINUTE","WEEK","SECOND","YEAR_MONTH","DAY_HOUR","DAY_MINUTE","DAY_SECOND","HOUR_MINUTE","HOUR_SECOND","MINUTE_SECOND"];$_m=["ENABLED"=>"ENABLE","DISABLED"=>"DISABLE","SLAVESIDE_DISABLED"=>"DISABLE ON SLAVE"];$J=$_POST;if($_POST&&!$m){if($_POST["drop"])query_redirect("DROP EVENT ".idf_escape($aa),substr(ME,0,-1),'Event has been dropped.');elseif(in_array($J["INTERVAL_FIELD"],$Yf)&&isset($_m[$J["STATUS"]])){$ol="\nON SCHEDULE ".($J["INTERVAL_VALUE"]?"EVERY ".q($J["INTERVAL_VALUE"])." $J[INTERVAL_FIELD]".($J["STARTS"]?" STARTS ".q($J["STARTS"]):"").($J["ENDS"]?" ENDS ".q($J["ENDS"]):""):"AT ".q($J["STARTS"]))." ON COMPLETION".($J["ON_COMPLETION"]?"":" NOT")." PRESERVE";queries_redirect(substr(ME,0,-1),($aa!=""?'Event has been altered.':'Event has been created.'),queries(($aa!=""?"ALTER EVENT ".idf_escape($aa).$ol.($aa!=$J["EVENT_NAME"]?"\nRENAME TO ".idf_escape($J["EVENT_NAME"]):""):"CREATE EVENT ".idf_escape($J["EVENT_NAME"]).$ol)."\n".$_m[$J["STATUS"]]." COMMENT ".q($J["EVENT_COMMENT"]).rtrim(" DO\n$J[EVENT_DEFINITION]",";").";"));}}$ni=false;if(!$J&&$aa!=""){$K=get_rows("SELECT * FROM information_schema.EVENTS WHERE EVENT_SCHEMA = ".q(DB)." AND EVENT_NAME = ".q($aa));$ni=!$K;$J=reset($K);}page_header(($aa!=""?'Alter event'.": ".h($aa):'Create event'),$m,"#events","",$ni,doc_link(['sql'=>"create-event.html"]));echo'
<form method="post">
<table class="layout">
<tr><th>Name<td><input name="EVENT_NAME" value="',h($J["EVENT_NAME"]),'" data-maxlength="64" autocapitalize="off">
<tr><th title="datetime">Start<td><input name="STARTS" value="',h("$J[EXECUTE_AT]$J[STARTS]"),'">
<tr><th title="datetime">End<td><input name="ENDS" value="',h($J["ENDS"]),'">
<tr><th>Every
<td><input type="number" name="INTERVAL_VALUE" value="',h($J["INTERVAL_VALUE"]),'" class="size"> ',html_select("INTERVAL_FIELD",$Yf,$J["INTERVAL_FIELD"]),'<tr><th>Status<td>',html_select("STATUS",$_m,$J["STATUS"]),'<tr><th>Comment<td><input name="EVENT_COMMENT" value="',h($J["EVENT_COMMENT"]),'" data-maxlength="64">
<tr><th><td>',checkbox("ON_COMPLETION","PRESERVE",$J["ON_COMPLETION"]=="PRESERVE",'On completion preserve'),'</table>
<p>';textarea("EVENT_DEFINITION",$J["EVENT_DEFINITION"]);echo'<p>
<input type=\'submit\' value=\'Save\'>
';if($aa!="")echo'<input type=\'submit\' name=\'drop\' value=\'Drop\'',confirm(sprintf('Drop %s?',$aa)),'>
';echo
input_token(),'</form>
';}elseif(isset($_GET["procedure"])){$ba=($_GET["name"]?:$_GET["procedure"]);$el=(isset($_GET["function"])?"FUNCTION":"PROCEDURE");$J=$_POST;$J["fields"]=(array)$J["fields"];if($_POST&&!process_fields($J["fields"])&&!$m){foreach($J["fields"]as$x=>$n){if($n["field"]=="")unset($J["fields"][$x]);}$Fi=routine($_GET["procedure"],$el);$Di=($Fi?routine_id($ba,$Fi):"");$ci=routine_id($J["name"],$J);$i=create_routine($el,$J);$Vg=substr(ME,0,-1);$th='Routine has been altered.';$o=$J["fields"];ksort($o);$o=array_values($o);$Qk=false;if(JUSH=="pgsql"&&$Fi){foreach($Fi["fields"]as$s=>$n){if($n["default"]!=""&&$o[$s]["default"]==""){$Qk=true;break;}}}if(!$_POST["drop"]&&$Di==$ci&&!$Qk&&connection()->flavor!="mysql")queries_redirect($Vg,$th,queries(substr_replace($i,(JUSH=="mssql"?' OR ALTER':' OR REPLACE'),6,0)));else{$jn="adminer_".uniqid();drop_create("DROP $el $Di",$i,"DROP $el $ci",create_routine($el,["name"=>$jn]+$J),"DROP $el ".routine_id($jn,$J),$Vg,'Routine has been dropped.',$th,'Routine has been created.',$ba,$J["name"]);}}$ni=false;if(!$_POST&&$ba!=""){$J=routine($_GET["procedure"],$el);$ni=!$J;$J["name"]=$ba;}$hl=strtolower($el);page_header(($ba!=""?(isset($_GET["function"])?'Alter function':'Alter procedure').": ".h($ba):(isset($_GET["function"])?'Create function':'Create procedure')),$m,"#routines","",$ni,doc_link(['sql'=>"create-procedure.html",'mariadb'=>"create-$hl/",'pgsql'=>"sql-create$hl.html",'cockroach'=>"create-$hl",'mssql'=>"t-sql/statements/create-$hl-transact-sql",]));if(!$_POST&&$ba=="")$J["language"]="sql";$Hb=(JUSH=="sql"?flat_collations():[]);$fl=routine_languages();echo($Hb?"<datalist id='collations'>".optionlist($Hb)."</datalist>":""),'
<form method="post" id="form">
<p>Name: <input name="name" value="',h($J["name"]),'" data-maxlength="64" autocapitalize="off">
',($fl?"<label>".'Language'.": ".html_select("language",array_keys($fl),$J["language"],on('change','routineLanguage',$fl))."</label>\n":""),'<input type=\'submit\' value=\'Save\'>
<div class="scrollable">
<table id="edit-fields" class="nowrap">
';edit_fields($J["fields"],$Hb,$el);if(isset($_GET["function"])){echo"<tr><td>".'Return type';edit_type("returns",(array)$J["returns"],$Hb,[],(JUSH=="pgsql"?["void","trigger"]:[]));}echo'</table>
',script("editFields();"),'</div>
<p>';textarea("definition",$J["definition"],20,80,($fl[$J["language"]]?:JUSH));echo'<p>
<input type=\'submit\' value=\'Save\'>
';if($ba!="")echo'<input type=\'submit\' name=\'drop\' value=\'Drop\'',confirm(sprintf('Drop %s?',$ba)),'>
';$il=routine_options($el);if($il){$Vi=false;foreach($il
as$x=>$Ao){$l=($Ao?reset($Ao):"");$J["options"][$x]=idx($J["options"],$x,$l);if($J["options"][$x]!=$l)$Vi=true;}print_fieldset("options",'Options',$Vi);echo"<table class='layout'>\n";foreach($il
as$x=>$Ao){$wg="label-option-$x";$sn=str_replace("_"," ",$x);$M=[];foreach($Ao
as$Y)$M[$Y]=(strpos($Y,"$sn ")===0?substr($Y,strlen($sn)+1):$Y);echo"<tr><th id='$wg'>$sn<td>".($M?html_select("options[$x]",$M,$J["options"][$x],"",$wg):"<input name='options[$x]' value='".h($J["options"][$x])."' aria-labelledby='$wg' autocapitalize='off'>")."\n";}echo"</table>\n</div></fieldset>\n";}echo
input_token(),'</form>
';}elseif(isset($_GET["sequence"])){$da=$_GET["sequence"];$J=$_POST;if($_POST&&!$m){$_=substr(ME,0,-1);$B=trim($J["name"]);if($_POST["drop"])query_redirect("DROP SEQUENCE ".idf_escape($da),$_,'Sequence has been dropped.');elseif($da=="")query_redirect("CREATE SEQUENCE ".idf_escape($B),$_,'Sequence has been created.');elseif($da!=$B)query_redirect("ALTER SEQUENCE ".idf_escape($da)." RENAME TO ".idf_escape($B),$_,'Sequence has been altered.');else
redirect($_);}$ni=(!$_POST&&$da!=""&&!get_val("SELECT relname FROM pg_class WHERE relkind = 'S' AND relnamespace = ".driver()->nsOid." AND relname = ".q($da)));page_header(($da!=""?'Alter sequence'.": ".h($da):'Create sequence'),$m,"#sequences","",$ni,doc_link(['pgsql'=>"sql-createsequence.html",'cockroach'=>"create-sequence",]));if(!$J)$J["name"]=$da;echo'
<form method="post">
<p><input name="name" value="',h($J["name"]),'" autocapitalize="off">
<input type=\'submit\' value=\'Save\'>
';if($da!="")echo"<input type='submit' name='drop' value='".'Drop'."'".confirm(sprintf('Drop %s?',$da)).">\n";echo
input_token(),'</form>
';}elseif(isset($_GET["type"])){function
enum_values($Gc){$Y="'(?:[^']|'')*'";if(!preg_match('~^AS\s+ENUM\s*\(\s*('.$Y.'(?:\s*,\s*'.$Y.')*)\s*\)$~i',$Gc,$A))return
null;preg_match_all('~'.$Y.'~',$A[1],$bh);return$bh[0];}function
add_enum_values($V,$Bi,$Zh){$Hi=enum_values($Bi);$hi=enum_values($Zh);if($Hi===null||$hi===null)return
null;$I=[];$s=0;foreach($hi
as$Y){if($Y===idx($Hi,$s))$s++;else$I[]="ALTER TYPE ".idf_escape($V)." ADD VALUE $Y".($s<count($Hi)?" BEFORE ".$Hi[$s]:"");}return($s==count($Hi)?$I:null);}$ea=$_GET["type"];$J=$_POST;$Qn=($ea!=""?array_search($ea,types(true)):0);$V=($Qn?type_definition(+$Qn):[]);$ti=($V["kind"]=='d'?"DOMAIN":"TYPE");if($_POST&&!$m){$_=substr(ME,0,-1);$B=trim($J["name"]);$Fa=trim(str_replace("\r","",$J["as"]));$ei=(preg_match('~^AS\s+(?!ENUM\b|RANGE\b|\()~i',$Fa)?"DOMAIN":"TYPE");$th='Type has been altered.';$b=(!$_POST["drop"]&&$ea!=""&&$ei==$ti?($Fa==$V["definition"]?[]:add_enum_values($ea,$V["definition"],$Fa)):null);if($b!==null){if($ea!=$B)$b[]="ALTER $ti ".idf_escape($ea)." RENAME TO ".idf_escape($B);if(!$b)redirect($_);$Xd=false;foreach($b
as$G){if(!queries($G)){$Xd=true;break;}}queries_redirect($_,$th,!$Xd);}else{$jn="adminer_".uniqid();drop_create("DROP $ti ".idf_escape($ea),"CREATE $ei ".idf_escape($B)." $Fa","DROP $ei ".idf_escape($B),"CREATE $ei ".idf_escape($jn)." $Fa","DROP $ei ".idf_escape($jn),$_,'Type has been dropped.',$th,'Type has been created.',$ea,$B);}}page_header(($ea!=""?'Alter type'.": ".h($ea):'Create type'),$m,"#user-types","",($Qn===false),doc_link(['pgsql'=>"sql-createtype.html",'cockroach'=>"create-type",]));if(!$J){$J["name"]=$ea;$J["as"]=($ea!=""?$V["definition"]:"AS ");}echo'
<form method="post">
<p>
','Name'.": <input name='name' value='".h($J['name'])."' autocapitalize='off'>\n";textarea("as",$J["as"]);echo"<p><input type='submit' value='".'Save'."'>\n";if($ea!="")echo"<input type='submit' name='drop' value='".'Drop'."'".confirm(sprintf('Drop %s?',$ea)).">\n";echo
input_token(),'</form>
';}elseif(isset($_GET["check"])){$a=$_GET["check"];$B="$_GET[name]";$J=$_POST;if($J&&!$m){$Vg=ME."table=".url_escape($a);$wh='Check has been dropped.';$uh='Check has been altered.';$vh='Check has been created.';if(JUSH=="sqlite"&&!(min_version(3.53)&&($B==""||idx(driver()->checkConstraints($a),$B)!=$B))){$ka=($J["drop"]?"":($J["name"]!=""?"CONSTRAINT ".idf_escape($J["name"])." ":"")."CHECK ($J[clause])");queries_redirect($Vg,($J["drop"]?$wh:($B!=""?$uh:$vh)),recreate_table($a,$a,[],[],[],"",[],"$B",$ka));}else{$b="ALTER TABLE ".table($a);$rb=" CHECK ($J[clause])";$jn="adminer_".uniqid();drop_create("$b DROP CONSTRAINT ".idf_escape($B),"$b ADD".($J["name"]!=""?" CONSTRAINT ".idf_escape($J["name"]):"").$rb,"$b DROP CONSTRAINT ".idf_escape($J["name"]),"$b ADD CONSTRAINT ".idf_escape($jn).$rb,"$b DROP CONSTRAINT ".idf_escape($jn),$Vg,$wh,$uh,$vh,$B,$J["name"]);}}$ni=false;if(!$J){$vb=driver()->checkConstraints($a);$ni=($B!=""&&!$vb[$B]);$J=["name"=>($B==""?object_name("CHECK",$a,[]):($vb[$B]!=$B?$B:"")),"clause"=>$vb[$B]];}page_header(($B!=""?'Alter check':'Create check'),$m,["table"=>$a],h($B!=""?$B:$a),$ni,doc_link(['sql'=>"create-table-check-constraints.html",'mariadb'=>"constraint/",'pgsql'=>"ddl-constraints.html#DDL-CONSTRAINTS-CHECK-CONSTRAINTS",'cockroach'=>"check",'mssql'=>"relational-databases/tables/create-check-constraints",'sqlite'=>"lang_createtable.html#check_constraints",]));echo'
<form method="post">
<p><label>Name: <input name="name" value="',h($J["name"]),'" data-maxlength="64" autocapitalize="off"></label>
<p>';textarea("clause",$J["clause"]);echo'<p><input type=\'submit\' value=\'Save\'>
';if($B!="")echo'<input type=\'submit\' name=\'drop\' value=\'Drop\'',confirm(sprintf('Drop %s?',$B)),'>
';echo
input_token(),'</form>
';}elseif(isset($_GET["trigger"])){$a=$_GET["trigger"];$B="$_GET[name]";$Ln=trigger_options();$J=trigger($B,$a);$ni=($B!=""&&!$J);$Sh=str_replace("{table}",$a,adminer()->namePattern("TRIGGER"));$J+=["Trigger"=>strtr($Sh,["{timing}"=>"b","{event}"=>"i","{columns}"=>"","{type}"=>"row"])];if($_POST){if(!$m&&in_array($_POST["Timing"],$Ln["Timing"])&&in_array($_POST["Event"],$Ln["Event"])&&in_array($_POST["Type"],$Ln["Type"])){$Ii=" ON ".table($a);$ed="DROP TRIGGER ".idf_escape($B).(JUSH=="pgsql"?$Ii:"");$Vg=ME."table=".url_escape($a);if($_POST["drop"])query_redirect($ed,$Vg,'Trigger has been dropped.');else{if($B!="")queries($ed);queries_redirect($Vg,($B!=""?'Trigger has been altered.':'Trigger has been created.'),queries(create_trigger($Ii,$_POST)));if($B!="")queries(create_trigger($Ii,$J+["Type"=>reset($Ln["Type"])]));}}$J=$_POST;}page_header(($B!=""?'Alter trigger':'Create trigger'),$m,["table"=>$a],h($B!=""?$B:$a),$ni,doc_link(['sql'=>"create-trigger.html",'pgsql'=>"sql-createtrigger.html",'cockroach'=>"create-trigger",'mssql'=>"t-sql/statements/create-trigger-transact-sql",'sqlite'=>"lang_createtrigger.html",'oracle'=>"lnpls/CREATE-TRIGGER-statement.html",]));$Vh=strtr(preg_quote($Sh),['\{timing\}'=>'[abi]','\{event\}'=>'[iud]*','\{columns\}'=>'.*','\{type\}'=>'(row|statement)']);$Jn=on('change','triggerChange',"^$Vh$",$Sh);$wi=on('input','triggerChange',"^$Vh$",$Sh);echo'
<form method="post" id="form">
<table class="layout">
<tr><th>Time
<td>',html_select("Timing",$Ln["Timing"],$J["Timing"],$Jn),'<tr><th>Event<td>',html_select("Event",$Ln["Event"],$J["Event"],$Jn),(in_array("UPDATE OF",$Ln["Event"])?" <input name='Of' value='".h($J["Of"])."' class='hidden'$wi>":""),'<tr><th>Type<td>',html_select("Type",$Ln["Type"],$J["Type"],$Jn),'<tr><th>Name<td><input name="Trigger" value="',h($J["Trigger"]),'" data-maxlength="64" autocapitalize="off">
</table>
',script("fire(qs('#form')['Timing'], 'change');"),'<p>';textarea("Statement",$J["Statement"]);echo'<p>
<input type=\'submit\' value=\'Save\'>
';if($B!="")echo'<input type=\'submit\' name=\'drop\' value=\'Drop\'',confirm(sprintf('Drop %s?',$B)),'>
';echo
input_token(),'</form>
';}elseif(isset($_GET["user"])){function
grant($Le,array$mk,$e,$Ii){if(!$mk)return
true;if($mk==["ALL PRIVILEGES","GRANT OPTION"])return($Le=="GRANT"?queries("$Le ALL PRIVILEGES$Ii WITH GRANT OPTION"):queries("$Le ALL PRIVILEGES$Ii")&&queries("$Le GRANT OPTION$Ii"));return
queries("$Le ".preg_replace('~(GRANT OPTION)\([^)]*\)~','\1',implode("$e, ",$mk).$e).$Ii);}function
queries_password($xe,$ro,$Gj){remember_query(sprintf($xe,$ro,"<password>"));return
connection()->query(sprintf($xe,$ro,q($Gj)));}$fa=$_GET["user"];$mk=[""=>["All privileges"=>""]];foreach(get_rows("SHOW PRIVILEGES")as$J){foreach(explode(",",($J["Privilege"]=="Grant option"?"":$J["Context"]))as$cc)$mk[$cc=="File access on server"?"Server Admin":$cc][$J["Privilege"]]=$J["Comment"];}unset($mk["Server Admin"]["Usage"]);foreach($mk["Tables"]as$x=>$X)unset($mk["Databases"][$x]);$bi=[];if($_POST){foreach($_POST["objects"]as$x=>$X)$bi[$X]=(array)$bi[$X]+idx($_POST["grants"],$x,[]);}$Me=[];$H=(isset($_GET["host"])?connection()->query("SHOW GRANTS FOR ".q($fa)."@".q($_GET["host"])):null);$ni=(isset($_GET["host"])&&!$H);if($H){while($J=$H->fetch_row()){if(preg_match('~GRANT (.*) ON (.*) TO ~',$J[0],$A)&&preg_match_all('~ *([^(,]*[^ ,(])( *\([^)]+\))?~',$A[1],$bh,PREG_SET_ORDER)){foreach($bh
as$X){if($X[1]!="USAGE")$Me["$A[2]$X[2]"][$X[1]]=true;if(preg_match('~ WITH GRANT OPTION~',$J[0]))$Me["$A[2]$X[2]"]["GRANT OPTION"]=true;}}}}if($_POST&&!$m){$Gi=(isset($_GET["host"])?q($fa)."@".q($_GET["host"]):"''");if($_POST["drop"])query_redirect("DROP USER $Gi",ME."privileges=",'User has been dropped.');else{$gi=q($_POST["user"])."@".q($_POST["host"]);$Gj=$_POST["pass"];$lc=false;$H=true;if($Gi!=$gi){$lc=queries_password("CREATE USER %s IDENTIFIED BY ".($_POST["hashed"]?"PASSWORD %s":"%s"),$gi,$Gj);$H=$lc;}elseif($Gj!="")$H=queries_password("SET PASSWORD FOR %s = ".(min_version(8,99)||$_POST["hashed"]?"%s":"PASSWORD(%s)"),$gi,$Gj);if($H){$al=[];foreach($bi
as$ti=>$Le){if(isset($_GET["grant"]))$Le=array_filter($Le);$Le=array_keys($Le);if(isset($_GET["grant"]))$al=array_diff(array_keys(array_filter($bi[$ti],'strlen')),$Le);elseif($Gi==$gi){$Ci=array_keys((array)$Me[$ti]);$al=array_diff($Ci,$Le);$Le=array_diff($Le,$Ci);unset($Me[$ti]);}if(preg_match('~^(.+)\s*(\(.*\))?$~U',$ti,$A)&&(!grant("REVOKE",$al,$A[2]," ON $A[1] FROM $gi")||!grant("GRANT",$Le,$A[2]," ON $A[1] TO $gi"))){$H=false;break;}}}if($H&&isset($_GET["host"])){if($Gi!=$gi)queries("DROP USER $Gi");elseif(!isset($_GET["grant"])){foreach($Me
as$ti=>$al){if(preg_match('~^(.+)(\(.*\))?$~U',$ti,$A))grant("REVOKE",array_keys($al),$A[2]," ON $A[1] FROM $gi");}}}if($H&&!Queries::$queries)redirect(ME."privileges=");queries_redirect(ME."privileges=",(isset($_GET["host"])?'User has been altered.':'User has been created.'),$H);if($lc)connection()->query("DROP USER $gi");}}page_header((isset($_GET["host"])?'Username'.": ".h("$fa@$_GET[host]"):'Create user'),$m,["privileges"=>['','Privileges']],"",$ni,doc_link(['sql'=>"grant.html",'mariadb'=>"grant"]));$J=$_POST;if($J)$Me=$bi;else{$J=$_GET+["host"=>get_val("SELECT SUBSTRING_INDEX(CURRENT_USER, '@', -1)")];$Me[(DB==""||$Me?"":idf_escape(addcslashes(DB,"%_\\"))).".*"]=[];}echo'<form method="post">
<table class="layout">
<tr><th>Server<td><input name="host" data-maxlength="60" value="',h($J["host"]),'" autocapitalize="off">
<tr><th>Username<td><input name="user" data-maxlength="80" value="',h($J["user"]),'" autocapitalize="off">
<tr><th>Password<td><input name="pass" id="pass" value="',h($J["pass"]),'" autocomplete="new-password">
',($J["hashed"]?"":script("typePassword(qs('#pass'));")),(min_version(8,99)?"":checkbox("hashed",1,$J["hashed"],'Hashed',on('click','hashedClick'))),'</table>

',"<table class='odds'>\n","<thead><tr><th colspan='2'>".'Privileges';$s=0;foreach($Me
as$ti=>$Le){echo'<th>'.($ti!="*.*"?"<input name='objects[$s]' value='".h($ti)."' size='10' autocapitalize='off'>":input_hidden("objects[$s]","*.*")."*.*");$s++;}echo"<tbody>\n";foreach([""=>"","Server Admin"=>'Server',"Databases"=>'Database',"Tables"=>'Table',"Procedures"=>'Routine',]as$cc=>$Kc){foreach((array)$mk[$cc]as$lk=>$f){echo"<tr><td".($Kc?">$Kc<td":" colspan='2'").' lang="en" title="'.h($f).'">'.h($lk);$s=0;foreach($Me
as$ti=>$Le){$B="'grants[$s][".h(strtoupper($lk))."]'";$Y=$Le[strtoupper($lk)];if($cc=="Server Admin"&&$ti!=(isset($Me["*.*"])?"*.*":".*"))echo"<td>";elseif(isset($_GET["grant"]))echo"<td><select name=$B><option><option value='1'".($Y?" selected":"").">".'Grant'."<option value='0'".($Y=="0"?" selected":"").">".'Revoke'."</select>";else
echo"<td align='center'><label class='block'>","<input type='checkbox' name=$B value='1'".($Y?" checked":"").($lk=="All privileges"?" id='grants-$s-all'":($lk=="Grant option"?"":on('click','grantsClick',"grants-$s-all"))).">","</label>";$s++;}}}echo"</table>\n",'<p>
<input type=\'submit\' value=\'Save\'>
';if(isset($_GET["host"]))echo'<input type=\'submit\' name=\'drop\' value=\'Drop\'',confirm(sprintf('Drop %s?',"$fa@$_GET[host]")),'>
';echo
input_token(),'</form>
';}elseif(isset($_GET["processlist"])){if(support("kill")){if($_POST&&!$m){$tg=0;foreach((array)$_POST["kill"]as$X){if(adminer()->killProcess($X))$tg++;}queries_redirect(ME."processlist=",lang_format(['%d process has been killed.','%d processes have been killed.'],$tg),$tg||!$_POST["kill"]);}}page_header('Process list',$m);echo'
<form method="post">
<div class="scrollable">
<table class="nowrap checkable odds"',on('click','tableClick').on('dblclick','tableClick'),'>
';$s=-1;foreach(adminer()->processList()as$s=>$J){if(!$s){echo"<thead><tr lang='en'>".(support("kill")?"<td class='hover'>":"");foreach($J
as$x=>$X)echo"<th>$x".doc_link(['sql'=>"show-processlist.html#processlist_".strtolower($x),'pgsql'=>"monitoring-stats.html#PG-STAT-ACTIVITY-VIEW",'oracle'=>"refrn/V-SESSION.html",]);echo"<tbody>\n";}$vf=(JUSH=="sql"?"Id":"pid");echo"<tr>".(support("kill")?"<td class='hover'>".checkbox("kill[]",$J[$vf],0,"","","","process-$s"):"");foreach($J
as$x=>$X)echo"<td".($x==$vf?" id='process-$s'":"").">".($X!=""&&((JUSH=="sql"&&$x=="Info"&&preg_match("~Query|Killed~",$J["Command"]))||(JUSH=="pgsql"&&$x=="query")||(JUSH=="oracle"&&$x=="sql_text"))?"<code class='sql jush-".JUSH."' data-full='".h($X)."'>".shorten_utf8($X,100,"</code>").' <a href="'.h(($J["db"]!=""?preg_replace('~&db=[^&]*~','',ME)."db=".url_escape($J["db"])."&":ME)."sql=".url_escape($X)).'">'.'Clone'.'</a>'.' '.copy_icon():h($X));echo"\n";}echo'</table>
</div>
<p>
',script("copyCode(qsl('table'));");if(support("kill"))echo
format_number($s+1)."/".sprintf('%d in total',max_connections()),"<p><input type='submit' value='".'Kill'."'>\n";echo
input_token(),'</form>
',script("tableCheck();");}elseif($_GET["select"]!=""){$a=$_GET["select"];$T=table_status1($a);$w=indexes($a);$o=fields($a);$we=column_foreign_keys($a);$Ai=$T["Oid"];$cl=[];$e=[];$ul=[];$Xi=[];$nn=null;foreach($o
as$x=>$n){$B=adminer()->fieldName($n);$Uh=html_entity_decode(strip_tags($B),ENT_QUOTES);if(isset($n["privileges"]["select"])&&$B!=""){$e[$x]=$Uh;if(is_shortable($n))$nn=adminer()->selectLengthProcess();}if(isset($n["privileges"]["where"])&&$B!="")$ul[$x]=$Uh;if(isset($n["privileges"]["order"])&&$B!="")$Xi[$x]=$Uh;$cl+=$n["privileges"];}list($M,$Oe)=adminer()->selectColumnsProcess($e,$w);$M=array_unique($M);$Oe=array_unique($Oe);$fg=count($Oe)<count($M);$Z=adminer()->selectSearchProcess($o,$w,$T);$C=adminer()->selectOrderProcess($o,$w);if($fg){$C=array_values(array_filter($C,function($X)use($M){return
in_array(preg_replace('~ DESC( NULLS LAST)?$~','',$X),$M);}));}$z=adminer()->selectLimitProcess();if($_GET["val"]&&is_ajax()){header("Content-Type: text/plain; charset=utf-8");foreach($_GET["val"]as$Zn=>$J){$Eb=bracket_escape(key($J),true);$Fa=convert_field($o[$Eb]);$M=[$Fa?:idf_escape($Eb)];$Z[]=where_check(bracket_escape($Zn,true),$o);$I=driver()->select($a,$M,$Z,$M);if($I)echo
first($I->fetch_row());}exit;}$hk=$co=[];foreach($w
as$v){if($v["type"]=="PRIMARY"){$hk=array_flip($v["columns"]);$co=($M?$hk:[]);foreach($co
as$x=>$X){if(in_array(idf_escape($x),$M))unset($co[$x]);}break;}}if($Ai&&!$hk){$hk=$co=[$Ai=>0];$w[]=["type"=>"PRIMARY","columns"=>[$Ai]];}if($_POST&&!$m){$Mo=$Z;if(!$_POST["all"]&&is_array($_POST["check"])){$vb=[];foreach($_POST["check"]as$rb)$vb[]=where_check($rb,$o);$Mo[]="((".implode(") OR (",$vb)."))";}$Oo=$Mo;$Mo=($Mo?"\nWHERE ".implode(" AND ",$Mo):"");if($_POST["export"]){save_settings(["output"=>$_POST["output"],"format"=>$_POST["format"]],"adminer_import");dump_headers($a);adminer()->dumpTable($a,"");$Al=($M?:["*"]);$fc=convert_fields($e,$o,$M);if($fc)$Al[]=substr($fc,2);$G="";if(is_array($_POST["check"])&&!$hk){$Ce=implode(", ",$Al)."\nFROM ".table($a);$Qe=($Oe&&$fg?"\nGROUP BY ".implode(", ",$Oe):"").($C?"\nORDER BY ".implode(", ",$C):"");$Wn=[];foreach($_POST["check"]as$X)$Wn[]="(SELECT".limit($Ce,"\nWHERE ".($Z?implode(" AND ",$Z)." AND ":"").where_check($X,$o).$Qe,1).")";$G=implode(" UNION ALL ",$Wn);}adminer()->dumpData($a,"table",$G,$Al,$Oo,($fg?$Oe:[]),$C);adminer()->dumpFooter();exit;}if(!adminer()->selectEmailProcess($Z,$we)){if($_POST["save"]||$_POST["delete"]){$H=true;$ra=0;$Wa=false;$O=[];if(!$_POST["delete"]){foreach($o
as$B=>$X){$u=bracket_escape($B);if(isset($_POST["fields"][$u])||$_FILES["fields-$u"]){$X=process_input($o[$B]);if($X!==null&&($_POST["clone"]||$X!==false))$O[idf_escape($B)]=($X!==false?$X:idf_escape($B));}}}if($_POST["delete"]||$O){$G=($_POST["clone"]?"INTO ".table($a)." (".implode(", ",array_keys($O)).")\nSELECT ".implode(", ",$O)."\nFROM ".table($a):"");if($_POST["all"]||($hk&&is_array($_POST["check"]))||$fg){$H=($_POST["delete"]?driver()->delete($a,$Mo):($_POST["clone"]?queries("INSERT $G$Mo".driver()->insertReturning($a)):driver()->update($a,$O,$Mo)));$ra=connection()->affected_rows;if(is_object($H))$ra+=$H->num_rows;}else{$Wa=count((array)$_POST["check"])>1&&driver()->begin();foreach((array)$_POST["check"]as$X){$Lo="\nWHERE ".($Z?implode(" AND ",$Z)." AND ":"").where_check($X,$o);$H=($_POST["delete"]?driver()->delete($a,$Lo,1):($_POST["clone"]?queries("INSERT".limit1($a,$G,$Lo)):driver()->update($a,$O,$Lo,1)));if(!$H)break;$ra+=connection()->affected_rows;}if($Wa&&$H&&!driver()->commit())$H=false;}}$th=lang_format(['%d item has been affected.','%d items have been affected.'],$ra);if($_POST["clone"]&&$H&&$ra==1){$Fg=last_id($H);if($Fg)$th=sprintf('Item%s has been inserted.'," $Fg");}queries_redirect(remove_from_uri($_POST["all"]&&$_POST["delete"]?"page|next":""),$th,$H);if($Wa)driver()->rollback();if(!$_POST["delete"]){$Xj=(array)$_POST["fields"];edit_form($a,array_intersect_key($o,$Xj),$Xj,!$_POST["clone"],$m);page_footer();exit;}}elseif(!$_POST["import"]){$H=true;$ra=0;$Wa=count((array)$_POST["val"])>1&&driver()->begin();foreach((array)$_POST["val"]as$Zn=>$J){$O=[];foreach($J
as$x=>$X){$x=bracket_escape($x,true);$O[idf_escape($x)]=(preg_match('~char|text|string~',$o[$x]["type"])||$X!=""?adminer()->processInput($o[$x],$X):"NULL");}$H=driver()->update($a,$O," WHERE ".($Z?implode(" AND ",$Z)." AND ":"").where_check(bracket_escape($Zn,true),$o),($fg||$hk?0:1)," ");if(!$H)break;$ra+=connection()->affected_rows;}if($Wa)$H=$H&&driver()->commit();queries_redirect(remove_from_uri(),lang_format(['%d item has been affected.','%d items have been affected.'],$ra),$H);if($Wa)driver()->rollback();}else{save_settings(["format"=>$_POST["separator"]],"adminer_import");$ge=get_file("csv_file",true);if(!is_string($ge))$m=upload_error($ge);elseif(!preg_match('~~u',$ge))$m='File must be in UTF-8 encoding.';else{$Ib=array_keys($o);$Gl=($_POST["separator"]=="csv"?",":($_POST["separator"]=="tsv"?"\t":";"));$pc=parse_csv($ge,$Gl);$ra=count($pc);driver()->begin();$K=[];foreach($pc
as$x=>$Ao){if(!$x&&(driver()->primary!=""||!array_diff($Ao,$Ib))){$Ib=$Ao;$ra--;}else{$O=[];foreach($Ao
as$s=>$Eb){$n=idx($o,$Ib[$s],["null"=>true]);$O[idf_escape($Ib[$s])]=($Eb==""&&$n["null"]?"NULL":q(csv_value($Eb)));}$K[]=$O;}}$H=(!$K||driver()->insertUpdate($a,$K,$hk));if($H)driver()->commit();queries_redirect(remove_from_uri("page|next"),lang_format(['%d row has been imported.','%d rows have been imported.'],$ra),$H);driver()->rollback();}}}}$Tm=adminer()->tableName($T);if(is_ajax()){page_headers();ob_start();}else
page_header('Select'.": $Tm",$m,[],"",(!$o&&support("table")),($o?doc_link([JUSH=>driver()->tableHelp($a,is_view($T))]):""));$O=null;if(isset($cl["insert"])||!support("table")){$O="";foreach((array)$_GET["where"]as$X){$Y=$X["val"];if(is_array($Y))$Y=(count($Y)==1&&preg_match('~^val-(.*)~s',reset($Y),$A)?$A[1]:"");if($X["col"]!=""&&$Y!=""&&($X["op"]=="="||(!$X["op"]&&(is_array($X["val"])||!preg_match('~[_%]~',$Y)))))$O
.="&set[".url_escape(bracket_escape($X["col"]))."]=".url_escape($Y);}}adminer()->selectLinks($T,$O);if(!$e&&support("table"))echo"<p class='error'>".'Unable to select the table.'."\n";else{echo"<form id='form'>\n","<div hidden>";hidden_fields_get();echo(DB!=""?input_hidden("db",DB).(isset($_GET["ns"])?input_hidden("ns",$_GET["ns"]):""):""),input_hidden("select",$a),"</div>\n";adminer()->selectColumnsPrint($M,$e);adminer()->selectSearchPrint($Z,$ul,$w,$T);adminer()->selectOrderPrint($C,$Xi,$w);adminer()->selectLimitPrint($z);if($nn!==null)adminer()->selectLengthPrint($nn);adminer()->selectActionPrint($w);$nm=[];foreach((array)$_GET["where"]as$X){if($X["op"]=="SQL")$nm[]=$X["val"];}$sm=($nm&&$_SERVER["HTTP_SEC_FETCH_SITE"]!="same-origin"?hash_hmac('sha256',json_encode([$a,$nm]),$_SESSION["token"]):"");echo($sm?input_hidden("sql_sig",$sm):""),"</form>\n";if($sm&&$_GET["sql_sig"]!==$sm){echo"<p class='error'>".'Invalid CSRF token. Submit the form again.'.' '.'If you did not send this request from Adminer, close this page.'."\n";page_footer();exit;}$D=$_GET["page"];$ze=null;if($D=="last"){$ze=get_val(count_rows($a,$Z,$fg,$Oe));$D=floor(max(0,intval($ze)-1)/$z);}$_l=$M;$Pe=$Oe;if(!$_l){$_l[]="*";$fc=convert_fields($e,$o,$M);if($fc)$_l[]=substr($fc,2);}foreach($M
as$x=>$X){$n=$o[idf_unescape($X)];if($n&&($Fa=convert_field($n)))$_l[$x]="$Fa AS $X";}if(JUSH=="pgsql"||JUSH=="mssql"){foreach((array)$_GET["columns"]as$x=>$X){if(isset($_l[$x])&&$X["fun"])$_l[$x].=" AS ".idf_escape(apply_sql_function($X["fun"],($X["col"]!=""?$X["col"]:"*")));}}if(!$fg&&$co){foreach($co
as$x=>$X){$_l[]=idf_escape($x);if($Pe)$Pe[]=idf_escape($x);}}$H=driver()->select($a,$_l,$Z,$Pe,$C,$z,$D,true);if(!is_object($H))echo"<p class='error'>".(adminer()->error()?:'Unknown error.')."\n";else{$td=[];$K=[];while($J=$H->fetch_assoc()){if($D&&JUSH=="oracle")unset($J["RNUM"]);$K[]=$J;}$cf=($z&&(support("cursor")?$_GET["next"]!="":count($K)>=$z));if(is_ajax()&&$cf)header("X-Next-Page: ".pagination_href($D+1));if($_GET["modify"]&&$K){$kh=max_input_vars(count($K[0])+1,20);echo($kh&&count($K)>$kh?"<p class='error'>".max_input_vars_error()."\n":"");}echo"<form method='post' enctype='multipart/form-data'".on_upload_progress($io).">\n";if($_GET["page"]!="last"&&$z&&$Oe&&$fg&&JUSH=="sql")$ze=get_val(" SELECT FOUND_ROWS()");if(!$K)echo"<p class='message'>".'No rows.'."\n";else{$Sa=adminer()->backwardKeys($a,$Tm);$Xk=[];reset($M);foreach($K[0]as$x=>$X){if(!isset($co[$x])){$X=idx($_GET["columns"],key($M))?:[];$Xk[$x]=["fun"=>$X["fun"],"col"=>($M?$X["col"]:$x)];next($M);}}echo"<div class='scrollable'>","<table id='table' class='nowrap checkable odds'".on('click','tableClick').on('dblclick','tableClick').on('keydown','editingKeydown').">\n","<thead><tr>".(!$Oe&&$M?"":"<td class='hover check sticky'><input type='checkbox' id='all-page' class='jsonly' title='".'All rows on this page'."'".on('click','formCheck','^check').">");$Wh=[];$Ek=1;foreach($Xk
as$x=>$X){$n=$o[$X["col"]];$B=($n?adminer()->fieldName($n,$Ek):($X["fun"]?($X["col"]!=""?h($X["col"]):"*"):h($x)));if($B!=""){$Ek++;$Wh[$x]=$B;$d=idf_escape($x);$sf=remove_from_uri('(order|desc)[^=]*|page|next').'&order[0]='.url_escape($x);$Kc="&desc[0]=1";$fm=preg_replace('~ DESC( NULLS LAST)?$~','',$C[0]);$hm=($fm==$d||$fm==$x);echo"<th id='th[".h(bracket_escape($x))."]'".($hm?" aria-sort='".($fm==$C[0]?"ascending":"descending")."'":"").">";$He=apply_sql_function(h($X["fun"]),$B);$gm=isset($n["privileges"]["order"])||$X["fun"];echo($gm?"<a href='".h($sf.($hm&&$fm==$C[0]?$Kc:''))."'>$He</a>":$He),doc_link([JUSH=>idx($n,"doc")]);$sh=($gm?"<a href='".h($sf.$Kc)."' title='".'descending'."' class='text'> ↓</a>":'');if(!$X["fun"]&&isset($n["privileges"]["where"]))$sh
.="<a href='#fieldset-search' title='".'Search'."' class='text jsonly'".on('click','selectSearch',$x)."> =</a>";echo($sh?"<span class='column'>$sh</span>":"");}}$Mg=[];if($_GET["modify"]){foreach($K
as$J){foreach($J
as$x=>$X)$Mg[$x]=max($Mg[$x],min(40,utf8_length((string)$X)));}}$nf=[];$mf=[];foreach((array)$_GET["where"]as$X){$X+=["col"=>"","op"=>"","val"=>""];$Eb=$X["col"];$tl=$X["val"];if(!is_array($tl)&&($tl!=""||preg_match('~NULL$~',$X["op"]))&&(!$X["op"]||in_array($X["op"],adminer()->operators($T)))){$Og=strtr(preg_quote($tl),["%"=>".*?","_"=>"."]);$Mj=["LIKE %%"=>$Og,"ILIKE %%"=>$Og,"REGEXP"=>$tl]+(JUSH=="pgsql"?["~"=>$tl,"~*"=>$tl]:[])+($Eb!=""?[]:["="=>'^'.preg_quote($tl).'\z',"IN"=>'^(?:'.implode("|",array_map('preg_quote',array_map('trim',explode(",",$tl)))).')\z',"LIKE"=>"^$Og\\z","ILIKE"=>"^$Og\\z","FIND_IN_SET"=>'(?<=^|,)'.preg_quote($tl).'(?=,|\z)',]);foreach(($Eb!=""?[$Eb=>$o[$Eb]]:$o)as$B=>$n){if($Eb!=""||is_searchable($n,$X)){$Mi=$X["op"]?:(!preg_match('~'.text_type().'~',$n["type"])?"IN":(preg_match('~%~',$tl)?"LIKE":"LIKE %%"));if(isset($Mj[$Mi])){$yb=preg_match('~^ILIKE|\*$~',$Mi)||($Mi!="~"&&preg_match('~^(sql|mssql|sqlite)$~',JUSH));$nf[$B][]="(?".($yb?"i":"").":$Mj[$Mi])";}elseif($Mi=="IS NULL"&&$Eb=="")$mf[$B]=true;}}}}echo($Sa?"<th>".'Relations':"")."<tbody>\n";$mn=h(remove_from_uri("text_length")."&text_length=");if(is_ajax())ob_end_clean();foreach(adminer()->rowDescriptions($K,$we)as$Ph=>$J){$Yn=unique_array($K[$Ph],$w);$af=($Yn||$fg);if(!$Yn){$Yn=[];foreach($K[$Ph]as$x=>$X){if(!in_array(idx(idx($Xk,$x,[]),"fun"),driver()->grouping))$Yn[$x]=$X;}}$Zn="";$s=0;foreach($Yn
as$x=>$X){$Wk=idx($Xk,$x,[]);if($M&&$Wk&&!isset($o[$Wk["col"]]))continue;$He=idx($Wk,"fun","");$Eb=($He?$Wk["col"]:$x);$n=(array)$o[$Eb];$eg=is_blob($n);if(!$He&&strlen($X)>64&&driver()->md5(idf_escape($Eb),$n)){$He="md5";$X=md5($eg?(string)driver()->value($X,$n):$X);}if($He){$Zn
.="&fun[$s]=".url_escape($He)."&col[$s]=".url_escape($Eb).($X!==null?"&val[$s]=".url_escape($X===false?"f":$X):"");$s++;}else$Zn
.="&".($X!==null?"where[".url_escape(bracket_escape($Eb))."]=".url_escape($X===false?"f":$X):"null[]=".url_escape($Eb));}$u=bracket_escape($Zn);$xg=function($x)use($u){$t="val[$u][".bracket_escape($x)."]";return(preg_match('~\s~',$t)?"":h($t));};$yg=array_filter(array_map($xg,($af?array_keys(array_intersect_key($Yn,$Wh)):[])));if(!$yg&&$Wh)$yg=array_filter([$xg(key($Wh))]);$yg=implode(" ",$yg);echo"<tr>".(!$Oe&&$M?"":"<td class='hover check sticky'>".($fg||information_schema(DB)?"":"<a href='".h(ME."edit=".url_escape($a).$Zn)."' class='edit'".($yg?" id='edit-$Ph' aria-labelledby='edit-$Ph $yg'":"").">".'edit'."</a> ").checkbox("check[]",substr($Zn,1),in_array(substr($Zn,1),(array)$_POST["check"]),"","","",$yg));foreach($J
as$x=>$X){if(isset($Wh[$x])){$He=$Xk[$x]["fun"];$Eb=$Xk[$x]["col"];$n=(array)$o[$x];if($X!=""&&(!isset($td[$x])||$td[$x]!=""))$td[$x]=(is_mail($X)?$Wh[$x]:"");$_="";if(is_blob($n)&&$X!="")$_=ME.'download='.url_escape($a).'&field='.url_escape($x).$Zn;if(!$_&&$X!==null){foreach((array)$we[$x]as$q){if(count($we[$x])==1||end($q["source"])==$x){$_="";foreach($q["source"]as$s=>$im)$_
.=where_link($s,$q["target"][$s],$K[$Ph][$im]);$_=($q["db"]!=""?preg_replace('~&db=[^&]*~',"&db=".url_escape($q["db"]),ME):ME).'select='.url_escape($q["table"]).$_;if($q["ns"]!="")$_=preg_replace('~&ns=[^&]*~',"&ns=".url_escape($q["ns"]),$_);if(count($q["source"])==1)break;}}}if($He=="count"&&$Eb==""){$_=ME."select=".url_escape($a);$s=0;foreach((array)$_GET["where"]as$vo){if(!array_key_exists($vo["col"],$Yn))$_
.=where_link($s++,$vo["col"],$vo["val"],$vo["op"]);}foreach($Yn
as$pg=>$vo){if(idx(idx($Xk,$pg,[]),"fun")){$_="";break;}$_
.=where_link($s++,$pg,$vo);}}$tf=select_value($X,$_,$n,$nn,($He?[]:idx($nf,$x,[])));if($X===null&&!$He&&isset($mf[$x]))$tf="<mark>$tf</mark>";$u=bracket_escape($Zn);$t=h("val[$u][".bracket_escape($x)."]");$Zj=idx(idx($_POST["val"],$u),bracket_escape($x));$fo=idx($n["privileges"],"update")&&!is_identity_always($n);$od=$K[$Ph][$x];$pd=!is_array($J[$x])&&!is_blob($n)&&is_utf8($od)&&!$He&&!$n["generated"]&&$fo;$V=($He=="min"||$He=="max"?$o[$Eb]["type"]:$n["type"]);$ln=preg_match('~text|json|lob~',$V);$gg=preg_match(number_type(),$V)||preg_match('~^(avg|ceil|char_length|count|count distinct|floor|len|length|round|sum|time_to_sec)$~',$He);echo"<td id='$t'".($gg&&($X===null||is_numeric(strip_tags($tf))||$V=="money")?" class='number'":"");if(($_GET["modify"]&&$pd&&$od!==null)||$Zj!==null){$We=h($Zj!==null?$Zj:$od);echo">".($ln?"<textarea name='$t' cols='30' rows='".(substr_count($od,"\n")+1)."'>\n$We</textarea>":"<input name='$t' value='$We' size='$Mg[$x]'>");}else{$Xg=(strpos($tf,"<i>…</i>")!==false);if($Xg&&!$He&&$n&&$X===$od)$tf=preg_replace('~<i>…</i>((</\w+>)*)$~',"\\1<a href='".addcslashes($mn,'\\$')."'".on('click','selectLoadText').">…</a>",$tf);$nd=adminer()->editVal($od,$n);echo($fo?" data-text='".($Xg?2:($ln?1:0))."'".($pd?"":" data-warning='".'Use the edit link to modify this value.'."'").($pd&&!$Xg&&html_entity_decode(strip_tags($tf),ENT_QUOTES,"UTF-8")!==$nd?" data-value='".h($nd)."'":""):"").">$tf";}}}if($Sa)echo"<td>";adminer()->backwardKeysPrint($Sa,$K[$Ph]);echo"</tr>\n";}if(is_ajax())exit;echo"</table>\n","</div>\n";}if(!is_ajax()){$qa=get_settings("adminer_import");if($K||$D||$cf){$Ld=true;if($_GET["page"]!="last"){if(!$z||(count($K)<$z&&($K||!$D)))$ze=($D?$D*$z:0)+count($K);elseif(JUSH!="sql"||!$fg){$ze=($fg?null:found_rows($T,$Z));$Ld=!driver()->hasEstimatedRows();if($ze===null||(!$Ld&&$ze<max(1e4,2*($D+1)*$z))){$ze=first(slow_query(count_rows($a,$Z,$fg,$Oe)));$Ld=true;}}}if(!support("cursor"))$cf=(($ze===false?count($K)+1:$ze-$D*$z)>$z);$rj=($z&&($cf||$D));if($rj)echo($cf?'<p><a href="'.h(pagination_href($D+1)).'" class="loadmore"'.on('click','selectLoadMore','Loading…').'>'.'Load more data'.'</a>':''),"\n";echo"<div class='footer'><div>\n";if($rj){$ih=($ze===false?$D+($K?(count($K)>=$z?2:1):0):floor(($ze-1)/$z));echo"<fieldset><legend>".'Page'."</legend>";if(!support("cursor")){echo
pagination(0,$D).($D>5?" …":"");for($s=max(1,$D-4);$s<min($ih,$D+5);$s++)echo
pagination($s,$D);if($ih>0)echo($D+5<$ih?" …":""),($Ld&&$ze!==false?pagination($ih,$D):" <a href='".h(remove_from_uri("page")."&page=last")."' title='~$ih'>".'last'."</a>");}else
echo
pagination(0,$D).($D>1?" …":""),($D?pagination($D,$D):""),($cf?pagination($D+1,$D)." …":"");echo"</fieldset>\n";}echo"<fieldset>","<legend>".'Whole result'."</legend>";$Sc=($Ld?"":"~ ").$ze;$wg=($ze!==false?($Ld?"":"~ ").lang_format(['%d row','%d rows'],$ze):"");echo
checkbox("all",1,0,$wg,on('click','countRows',$Sc))."\n","</fieldset>\n";if(adminer()->selectCommandPrint())echo'<fieldset',($_GET["modify"]?'':" title='".'Ctrl+click on a value to modify it.'."'"),'>
<legend><a href=\'',h($_GET["modify"]?remove_from_uri("modify"):relative_uri()."&modify=1"),'\'>Modify</a></legend><div>
<input type=\'submit\' id=\'save\' value=\'Save\'',($_GET["modify"]||$_POST["val"]?'':" class='jsonly' disabled"),'>
</div></fieldset>

<fieldset><legend>Selected <span id="selected"></span></legend><div>
<input type=\'submit\' name=\'edit\' value=\'Edit\'>
',(support("sql")?"<input type='submit' name='clone' value='".'Clone'."'>\n":""),'<input type=\'submit\' name=\'delete\' value=\'Delete\'',confirm(),'>
</div></fieldset>
';$xe=adminer()->dumpFormat();foreach((array)$_GET["columns"]as$d){if($d["fun"]||($d["col"]!=""&&!isset($o[$d["col"]]))){unset($xe['sql']);break;}}if($xe){print_fieldset("export",'Export'." <span id='selected2'></span>");$mj=adminer()->dumpOutput();echo($mj?html_select("output",$mj,$qa["output"])." ":""),html_select("format",$xe,$qa["format"])," <input type='submit' name='export' value='".'Export'."'>\n","</div></fieldset>\n";}adminer()->selectEmailPrint(array_filter($td,'strlen'),$e);echo"</div></div>\n";}if(adminer()->selectImportPrint())echo"<p>","<a href='#import' class='toggle'>".'Import'."</a>","<span id='import'".($_POST["import"]?"":" class='hidden'").">: ",($io?input_hidden(ini_get("session.upload_progress.name"),$io):""),file_input(" name='csv_file'"," ".html_select("separator",["csv"=>"CSV,","csv;"=>"CSV;","tsv"=>"TSV"],$qa["format"])." <input type='submit' name='import' value='".'Import'."'>".($io?" <progress class='jsonly hidden' max='1' value='0'></progress>":"")),"</span>";echo
input_token(),"</form>\n",(!$Oe&&$M?"":script("tableCheck();"));}}}if(is_ajax()){ob_end_clean();exit;}}elseif(isset($_GET["variables"])){$Q=isset($_GET["status"]);page_header($Q?'Status':'Variables');$Bo=($Q?adminer()->showStatus():adminer()->showVariables());if(!$Bo)echo"<p class='message'>".'No rows.'."\n";else{echo"<table>\n";foreach($Bo
as$J){echo"<tr>";$x=array_shift($J);echo"<th><code class='jush-".JUSH.($Q?"status":"set")."'>".h($x)."</code>";foreach($J
as$X)echo"<td>".nl_br(h($X));}echo"</table>\n";}}elseif(isset($_GET["script"])){header("Content-Type: application/json; charset=utf-8");if($_GET["script"]=="db"){$Hm=["Data_length"=>0,"Index_length"=>0,"Data_free"=>0];foreach(table_status()as$B=>$T){json_row("Comment-$B",h($T["Comment"]).($T["Error"]?" <span class='error'>".h($T["Error"])."</span>":""));if(!is_view($T)||preg_match('~materialized~i',$T["Engine"])){foreach(["Engine","Collation"]as$x)json_row("$x-$B",h($T[$x]));foreach(array_keys($Hm+["Auto_increment"=>0,"Rows"=>0])as$x){if(array_key_exists($x,$T))json_row("$x-$B",format_status($T,$x));if($T[$x]!=""&&isset($Hm[$x]))$Hm[$x]+=($T["Engine"]!="InnoDB"||$x!="Data_free"?$T[$x]:0);}}}if(function_exists('Adminer\db_status'))$Hm=db_status();foreach($Hm
as$x=>$X)json_row("sum-$x",adminer()->formatSizeValue($X));json_row("");}else{foreach(count_tables(adminer()->databases(false))as$k=>$X){json_row("tables-$k",format_number($X));json_row("size-$k",db_size($k));}json_row("");}exit;}else{if(!isset($_GET["select"])&&support("single_table")){$U=tables_list();if($U)redirect(ME.(support("table")?"table=":"select=").url_escape(key($U)));}$ph=ME.(isset($_GET["select"])?"select=&":"");$dn=array_merge((array)$_POST["tables"],(array)$_POST["views"]);if($dn&&!$m&&!$_POST["search"]){$H=true;$th="";if(JUSH=="sql"&&$_POST["tables"]&&count($_POST["tables"])>1&&($_POST["drop"]||$_POST["truncate"]||$_POST["copy"]))queries("SET foreign_key_checks = 0");if($_POST["truncate"]){if($_POST["tables"])$H=truncate_tables($_POST["tables"]);$th='Tables have been truncated.';}elseif($_POST["move"]){$H=move_tables((array)$_POST["tables"],(array)$_POST["views"],$_POST["target"]);$th='Tables have been moved.';}elseif($_POST["copy"]){$H=copy_tables((array)$_POST["tables"],(array)$_POST["views"],$_POST["target"]);$th='Tables have been copied.';}elseif($_POST["drop"]){if($_POST["views"])$H=drop_views($_POST["views"]);if($H&&$_POST["tables"])$H=drop_tables($_POST["tables"]);$th='Tables have been dropped.';}elseif(JUSH=="sqlite"&&$_POST["check"]){foreach((array)$_POST["tables"]as$S){foreach(get_rows("PRAGMA integrity_check(".q($S).")")as$J)$th
.="<b>".h($S)."</b>: ".h($J["integrity_check"])."<br>";}}elseif(JUSH=="mssql"&&$_POST["check"]){foreach((array)$_POST["tables"]as$S){foreach(get_rows("DBCC CHECKTABLE (".q(table($S)).") WITH TABLERESULTS")as$J)$th
.="<b>".h($S)."</b>: ".h($J["MessageText"])."<br>";}}elseif(JUSH!="sql"){$H=(JUSH=="sqlite"?queries("VACUUM"):apply_queries("VACUUM".($_POST["optimize"]?" ANALYZE":""),(array)$_POST["tables"]));$th='Tables have been optimized.';}elseif(!$_POST["tables"])$th='No tables.';elseif($H=queries(($_POST["optimize"]?"OPTIMIZE":($_POST["check"]?"CHECK":($_POST["repair"]?"REPAIR":"ANALYZE")))." TABLE ".implode(", ",array_map('Adminer\idf_escape',$_POST["tables"])))){while($J=$H->fetch_assoc())$th
.="<b>".h($J["Table"])."</b>: ".h($J["Msg_text"])."<br>";}queries_redirect(relative_uri(),$th,$H);}page_header(($_GET["ns"]==""?'Database'.": ".h(DB):'Schema'.": ".h($_GET["ns"])),$m,true);if(adminer()->homepage()){if($_GET["ns"]!==""){if(support("scheme")&&support("comment")){$f=schema_comment($_GET["ns"]);if($f!="")echo"<p class='nowrap'>".'Comment'.": ".adminer()->commentValue('SCHEMA',$f)."\n";}$C=$_GET["order"];$Ee=($C||support("fast_status"));echo"<div>\n","<h3 id='tables-views'>".'Tables and views'."</h3>\n";$cn=($Ee?table_status():tables_list());$ke=$_GET["filter"];if($ke!=""){foreach($cn
as$S=>$Q){if(stripos("$S",$ke)===false)unset($cn[$S]);}}if(!$cn)echo"<p class='message'>".'No tables.'."\n";else{echo"<form method='post'>\n";if(support("table")){echo"<fieldset><legend>".'Search data in tables'." <span id='selected2'></span></legend><div>";$Mi=idx($_POST,"op",JUSH=="elastic"?"should":"LIKE %%");echo
html_select("op",adminer()->operators(),$Mi);$G=($_POST?$_POST["query"]:$_GET["query"]);echo" <input type='search' name='query' value='".h($G!=""?$G:$ke)."'".on('keydown','submitKeydown','search').">"," <input type='submit' name='search' value='".'Search'."'>\n","</div></fieldset>\n";if(!$m&&(!$_POST||$_POST["search"])&&$G!="")search_tables($G,$Mi);}echo"<div class='scrollable'>\n","<table class='nowrap checkable odds'".on('click','tableClick').on('dblclick','tableClick').">\n",'<thead><tr>','<td class="hover"><input id="check-all" type="checkbox" class="jsonly" title="'.'All'.'"'.on('click','formCheck','^(tables|views)\[').'>';$e=["Name"=>(support("table")||support("indexes")?['Table',"table",'Show structure']:['Table']),"Engine"=>['Engine'.doc_link(['sql'=>'storage-engines.html'])],];$Hb=collations();if($Hb)$e["Collation"]=['Collation'.doc_link(['sql'=>'charset-charsets.html','mariadb'=>'supported-character-sets-and-collations/'])];if(function_exists('Adminer\alter_table'))$e["Data_length"]=['Data Length'.doc_link(['sql'=>'show-table-status.html','pgsql'=>'functions-admin.html#FUNCTIONS-ADMIN-DBOBJECT','oracle'=>'refrn/ALL_TABLES.html']),"create",'Alter table',];if(support("indexes"))$e["Index_length"]=['Index Length'.doc_link(['sql'=>'show-table-status.html','pgsql'=>'functions-admin.html#FUNCTIONS-ADMIN-DBOBJECT']),"indexes",'Alter indexes',];$e["Data_free"]=['Data Free'.doc_link(['sql'=>'show-table-status.html']),"edit",'New item'];if(function_exists('Adminer\alter_table'))$e["Auto_increment"]=['Auto Increment'.doc_link(['sql'=>'example-auto-increment.html','mariadb'=>'auto_increment/']),"auto_increment=1&create",'Alter table',];$e["Rows"]=['Rows'.doc_link(['sql'=>'show-table-status.html','pgsql'=>'catalog-pg-class.html#CATALOG-PG-CLASS','oracle'=>'refrn/ALL_TABLES.html']),"select",'Select data',];if(support("comment"))$e["Comment"]=['Comment'.doc_link(['sql'=>'show-table-status.html','pgsql'=>'functions-info.html#FUNCTIONS-INFO-COMMENT-TABLE','cockroach'=>'comment-on']),];$e=adminer()->tablesColumns($e);$Rh=$e["Name"];unset($e["Name"]);echo'<th class="sticky"'.(!$C&&!preg_match('~^(sqlite|mongo)$~',JUSH)?" aria-sort='ascending'":'').'><a href="'.h(substr($ph,0,-1))."\">$Rh[0]</a>";$Ga=['Engine','Collation','Comment'];foreach($e
as$x=>$d)echo"<th".($C==$x?" aria-sort='".(in_array($x,$Ga)?"ascending":"descending")."'":"")."><a href='".h($ph)."order=$x'>$d[0]</a>";echo"<tbody>\n";if($C){uasort($cn,function($ha,$Pa)use($C,$Ga){$I=($ha[$C]<$Pa[$C]?-1:($ha[$C]>$Pa[$C]?1:0));return(in_array($C,$Ga)?$I:-$I);});}$U=0;$Hm=["Data_length"=>0,"Index_length"=>0,"Data_free"=>0];$s=0;foreach($cn
as$B=>$Q){$Eo=($Ee?is_view($Q):$Q!==null&&!preg_match('~table|sequence~i',$Q));$Q=($Ee?$Q:['Engine'=>$Q]);$t="table-".($s++);echo'<tr><td class="hover">'.checkbox(($Eo?"views[]":"tables[]"),$B,in_array("$B",$dn,true),"","","",$t),'<th class="sticky">'.($Rh[1]?"<a href='".h(ME."$Rh[1]=").url_escape($B)."' title='$Rh[2]' id='$t'>".h($B).'</a>':h($B));if($Eo&&!preg_match('~materialized~i',$Q['Engine'])){$sn='View';echo'<td colspan="'.(count($e)-($e["Rows"]?1:0)-($e["Comment"]?1:0)).'">'.(support("view")?"<a href='".h(ME)."view=".url_escape($B)."' title='".'Alter view'."'>$sn</a>":$sn);if($e["Rows"])echo"<td align='right'><a href='".h(ME)."select=".url_escape($B)."' title='".'Select data'."'>?</a>";if($e["Comment"])echo'<td>'.h($Q['Comment']);}else{if($Ee){foreach(array_keys($Hm)as$x)$Hm[$x]+=($Q["Engine"]!="InnoDB"||$x!="Data_free"?idx($Q,$x):0);}foreach($e
as$x=>$d){$t=" id='$x-".h($B)."'";echo($d[1]?"<td align='right'>".($x=="Index_length"&&$Q["invalid_index"]?"<span class='error'>INVALID</span> ":"")."<a href='".h(ME."$d[1]=").url_escape($B)."'$t title='$d[2]'>".format_status($Q,$x)."</a>":"<td$t>".h(idx($Q,$x,'?')).($x=="Comment"&&$Q["Error"]?" <span class='error'>".h($Q["Error"])."</span>":""));}$U++;}echo"\n";}echo"<tr><td class='hover'><th class='sticky'>".sprintf('%d in total',count($cn)),($e["Engine"]?"<td>".h(JUSH=="sql"?get_val("SELECT @@default_storage_engine"):""):""),($e["Collation"]?"<td>".h(db_collation(DB,$Hb)):'');if($Ee&&function_exists('Adminer\db_status'))$Hm=db_status();foreach($Hm
as$x=>$Gm)echo($e[$x]?"<td align='right' id='sum-$x'>".($Ee?adminer()->formatSizeValue($Gm):""):"");echo"\n","</table>\n",($Ee?'':script("ajaxSetHtml('".js_escape(ME)."script=db');")),"</div>\n";if(!information_schema(DB)){$xo="<input type='submit' value='".'Vacuum'."'".on_help("VACUUM")."> ";$Ri="<input type='submit' name='optimize' value='".'Optimize'."'".on_help(JUSH=="sql"?"OPTIMIZE TABLE":"VACUUM ANALYZE")."> ";$jk=(JUSH=="sqlite"?$xo."<input type='submit' name='check' value='".'Check'."'".on_help("PRAGMA integrity_check")."> ":(JUSH=="pgsql"?$xo.$Ri:(JUSH=="mssql"?"<input type='submit' name='check' value='".'Check'."'".on_help("DBCC CHECKTABLE")."> ":(JUSH=="sql"?"<input type='submit' value='".'Analyze'."'".on_help("ANALYZE TABLE")."> ".$Ri."<input type='submit' name='check' value='".'Check'."'".on_help("CHECK TABLE")."> "."<input type='submit' name='repair' value='".'Repair'."'".on_help("REPAIR TABLE")."> ":"")))).(function_exists('Adminer\truncate_tables')?"<input type='submit' name='truncate' value='".'Truncate'."'".confirm().on_help(JUSH=="sqlite"?"DELETE":"TRUNCATE".(JUSH=="pgsql"?"":" TABLE"))."> ":"").(function_exists('Adminer\drop_tables')?"<input type='submit' name='drop' value='".'Drop'."'".confirm().on_help("DROP TABLE").">":"");echo($jk?"<div class='footer'><div>\n<fieldset><legend>".'Selected'." <span id='selected'></span></legend><div>$jk\n</div></fieldset>\n":"");$j=(support("scheme")?adminer()->schemas():adminer()->databases());if(count($j)!=1&&function_exists('Adminer\move_tables')){echo"<fieldset><legend>".'Move to another database'." <span id='selected3'></span></legend><div>";$k=(isset($_POST["target"])?$_POST["target"]:(support("scheme")?$_GET["ns"]:DB));echo($j?html_select("target",$j,$k):'<input name="target" value="'.h($k).'" autocapitalize="off">'),"</label> <input type='submit' name='move' value='".'Move'."'>",(support("copy")?" <input type='submit' name='copy' value='".'Copy'."'> ".checkbox("overwrite",1,$_POST["overwrite"],'overwrite'):""),"</div></fieldset>\n";}echo"<input type='hidden' name='all' value=''".on('click','countTables',$U).">\n",input_token(),"</div></div>\n";}echo"</form>\n",script("tableCheck();");}echo(function_exists('Adminer\alter_table')?"<p class='links hover'><a href='".h(ME)."create='>".'Create table'."</a>\n":''),(support("view")?"<a href='".h(ME)."view='>".'Create view'."</a>\n":""),"</div>\n";if(support("routine")){echo"<div>\n","<h3 id='routines'>".'Routines'."</h3>\n";$kl=routines();if($kl){echo"<table class='odds'>\n",'<thead><tr><th>'.'Name'.'<th>'.'Type'.'<th>'.'Return type'."<td class='hover'><tbody>\n";foreach($kl
as$s=>$J){$t="routine-$s";$B=($J["SPECIFIC_NAME"]==$J["ROUTINE_NAME"]?"":"&name=".url_escape($J["ROUTINE_NAME"]));echo'<tr>',"<th id='$t'><a href=\"".h(ME.($J["ROUTINE_TYPE"]!="PROCEDURE"?'callf=':'call=').url_escape($J["SPECIFIC_NAME"]).$B).'"'.' title="'.($J["DTD_IDENTIFIER"]=="trigger"?'Triggers':'Call').'">'.h($J["ROUTINE_NAME"]).'</a>','<td>'.h($J["ROUTINE_TYPE"]),'<td>'.h($J["DTD_IDENTIFIER"]),'<td class="hover"><a href="'.h(ME.($J["ROUTINE_TYPE"]!="PROCEDURE"?'function=':'procedure=').url_escape($J["SPECIFIC_NAME"]).$B).'"'." id='$t-alter' aria-labelledby='$t-alter $t'>".'Alter'."</a>";}echo"</table>\n";}echo'<p class="links hover">'.(support("procedure")?'<a href="'.h(ME).'procedure=">'.'Create procedure'.'</a>':'').'<a href="'.h(ME).'function=">'.'Create function'."</a>\n","</div>\n";}if(support("sequence")){echo"<div>\n","<h3 id='sequences'>".'Sequences'."</h3>\n";$Kl=get_vals("SELECT relname FROM pg_class WHERE relkind = 'S' AND relnamespace = ".driver()->nsOid." ORDER BY relname");if($Kl){echo"<table class='odds'>\n","<thead><tr><th>".'Name'."<tbody>\n";foreach($Kl
as$X)echo"<tr><th><a href='".h(ME)."sequence=".url_escape($X)."'>".h($X)."</a>\n";echo"</table>\n";}echo"<p class='links hover'><a href='".h(ME)."sequence='>".'Create sequence'."</a>\n","</div>\n";}if(support("type")){echo"<div>\n","<h3 id='user-types'>".'User types'."</h3>\n";$to=types();if($to){echo"<table class='odds'>\n","<thead><tr><th>".'Name'."<tbody>\n";foreach($to
as$X)echo"<tr><th><a href='".h(ME)."type=".url_escape($X)."'>".h($X)."</a>\n";echo"</table>\n";}echo"<p class='links hover'><a href='".h(ME)."type='>".'Create type'."</a>\n","</div>\n";}if(support("event")){echo"<div>\n","<h3 id='events'>".'Events'."</h3>\n";$K=get_rows("SHOW EVENTS");if($K){echo"<table>\n","<thead><tr><th>".'Name'."<th>".'Schedule'."<th>".'Start'."<th>".'End'."<td class='hover'><tbody>\n";foreach($K
as$s=>$J){$t="event-$s";echo"<tr>","<th id='$t'>".h($J["Name"]),"<td>".($J["Execute at"]?'At given time'."<td>".h($J["Execute at"]):'Every'." ".h($J["Interval value"])." ".h($J["Interval field"])."<td>".h($J["Starts"])),"<td>".h($J["Ends"]),'<td class="hover"><a href="'.h(ME).'event='.url_escape($J["Name"])."\" id='$t-alter' aria-labelledby='$t-alter $t'>".'Alter'.'</a>';}echo"</table>\n";$Id=get_val("SELECT @@event_scheduler");if($Id&&$Id!="ON")echo"<p class='error'><code class='jush-sqlset'>event_scheduler</code>: ".h($Id)."\n";}echo'<p class="links hover"><a href="'.h(ME).'event=">'.'Create event'."</a>\n","</div>\n";}}elseif(support("extension")){$Ud=get_rows("SELECT e.extname, e.extversion, n.nspname, obj_description(e.oid, 'pg_extension') AS comment
FROM pg_extension e
JOIN pg_namespace n ON n.oid = e.extnamespace
ORDER BY e.extname");if($Ud){echo"<div>\n","<h3 id='extensions'>".'Extensions'."</h3>\n","<table class='odds'>\n","<thead><tr><th>".'Name'."<th>".'Version'."<th>".'Schema'."<th>".'Comment'."<tbody>\n";foreach($Ud
as$J)echo"<tr><th><code class='jush-pgsqlext'>".h($J["extname"])."</code>","<td>".h($J["extversion"]),"<td><a href='".h(substr(ME,0,-1).url_escape($J["nspname"]))."'>".h($J["nspname"])."</a>","<td>".h($J["comment"]),"\n";echo"</table>\n","</div>\n";}}}}page_footer();