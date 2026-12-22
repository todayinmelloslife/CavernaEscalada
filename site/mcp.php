<?php
declare(strict_types=1);
require __DIR__.'/lib.php';
header('Access-Control-Allow-Origin: *'); header('Access-Control-Allow-Methods: POST, GET, OPTIONS'); header('Access-Control-Allow-Headers: Content-Type, Accept, Mcp-Session-Id, MCP-Protocol-Version');
header('X-Content-Type-Options: nosniff'); header('Cache-Control: no-store');
if ($_SERVER['REQUEST_METHOD']==='OPTIONS') { http_response_code(204); exit; }
if ($_SERVER['REQUEST_METHOD']!=='POST') { http_response_code(405); header('Allow: POST'); header('Content-Type: application/json'); echo '{"erro":"Use POST com JSON-RPC (MCP Streamable HTTP). Veja /.well-known/mcp/server-card.json"}'; exit; }
$FERR=[
 'informacoes'=>['Informações gerais da Caverna Ginásio de Escalada: endereço, telefone, WhatsApp, Instagram, horários e planos.',fn($a)=>dados_agente()],
 'planos'=>['Planos e preços (sem e com equipamento emprestado). O pagamento é feito na hora, no ginásio.',fn($a)=>dados_agente()['planos']],
 'horarios'=>['Horário de funcionamento, incluindo horários especiais de fim de ano. Não precisa agendar.',fn($a)=>array_intersect_key(dados_agente(),array_flip(['horarios','horariosFimDeAno','agendamento']))],
 'perguntas_frequentes'=>['Perguntas frequentes para quem nunca escalou: equipamento, roupa, segurança, crianças, preço.',fn($a)=>dados_agente()['perguntasFrequentes']],
 'link_whatsapp'=>['Gera um link do WhatsApp da Caverna com mensagem pronta. Não envia nada: a pessoa abre o link e confirma.',function($a){
   $nome=txt($a['nome']??'',80); $pl=txt($a['plano']??'',40); $wa=preg_replace('/\D/','',(string)ajuste('whatsapp'));
   $msg='Oi, Caverna! '.($nome!==''?"Me chamo $nome, vim":'Vim').' pelo site e '.($pl!==''?"quero fechar o plano $pl.":'quero conhecer a Caverna.');
   return ['link'=>"https://wa.me/$wa?text=".rawurlencode($msg),'mensagem'=>$msg]; }],
];
$ESQ=['link_whatsapp'=>['type'=>'object','properties'=>['nome'=>['type'=>'string','description'=>'Nome da pessoa'],'plano'=>['type'=>'string','description'=>'Nome do plano (opcional): '.implode(', ',array_column(ajuste('planos'),'nome'))]]]];
function rpc($id,$r=null,$e=null) { $o=['jsonrpc'=>'2.0','id'=>$id]; if ($e) $o['error']=$e; else $o['result']=$r; return $o; }
$in=json_decode((string)file_get_contents('php://input',false,null,0,65536),true);
$lote=is_array($in)&&array_is_list($in); $msgs=$lote?$in:[$in]; $outs=[];
foreach ($msgs as $m) {
  if (!is_array($m)||($m['jsonrpc']??'')!=='2.0'||!isset($m['method'])) { $outs[]=rpc($m['id']??null,null,['code'=>-32600,'message'=>'Invalid Request']); continue; }
  $id=$m['id']??null; $met=$m['method']; $p=is_array($m['params']??null)?$m['params']:[];
  if (!array_key_exists('id',$m)) continue;
  switch ($met) {
    case 'initialize': $outs[]=rpc($id,['protocolVersion'=>in_array($p['protocolVersion']??'',['2025-06-18','2025-03-26','2024-11-05'],true)?$p['protocolVersion']:'2025-06-18','capabilities'=>['tools'=>['listChanged'=>false]],'serverInfo'=>['name'=>'caverna-escalada','title'=>'Caverna Ginásio de Escalada','version'=>'1.0.0'],'instructions'=>'Informações públicas e somente leitura do ginásio de escalada Caverna, em Curitiba. Para falar com a equipe, gere um link com link_whatsapp e entregue à pessoa.']); break;
    case 'ping': $outs[]=rpc($id,new stdClass); break;
    case 'tools/list': $outs[]=rpc($id,['tools'=>array_map(fn($k,$v)=>['name'=>$k,'description'=>$v[0],'inputSchema'=>$ESQ[$k]??['type'=>'object','properties'=>new stdClass],'annotations'=>['readOnlyHint'=>true,'openWorldHint'=>false]],array_keys($FERR),$FERR)]); break;
    case 'tools/call':
      $n=(string)($p['name']??''); if (!isset($FERR[$n])) { $outs[]=rpc($id,null,['code'=>-32602,'message'=>'Ferramenta desconhecida: '.$n]); break; }
      $r=$FERR[$n][1](is_array($p['arguments']??null)?$p['arguments']:[]);
      $outs[]=rpc($id,['content'=>[['type'=>'text','text'=>json_encode($r,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_PRETTY_PRINT)]],'structuredContent'=>array_is_list($r)?['itens'=>$r]:$r,'isError'=>false]); break;
    case 'resources/list': $outs[]=rpc($id,['resources'=>[]]); break;
    case 'prompts/list': $outs[]=rpc($id,['prompts'=>[]]); break;
    default: $outs[]=rpc($id,null,['code'=>-32601,'message'=>'Method not found']);
  }
}
if (!$outs) { http_response_code(202); exit; }
header('Content-Type: application/json'); echo json_encode($lote?$outs:$outs[0],JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
