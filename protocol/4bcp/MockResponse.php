<?php
// SPDX-License-Identifier: Apache-2.0
// Strict offline raw mock response consumer; no Web-to-AVR transport.
final class MockResponse {
    public const MAX_LINE = 1024; // includes LF; consumer limit, not production protocol
    private const SENSORS = [0xFFFF1001 => [2550,7750], 0xFFFF1002 => [-1050,10000], 0xFFFF1005 => [2410,8010], 0xFFFF1006 => [2490,7900]];
    private static function need(bool $condition): void { if (!$condition) throw new InvalidArgumentException('Invalid mock response'); }
    private static function fields(mixed $value, array $keys): void {
        self::need($value instanceof stdClass);
        $actual=array_keys(get_object_vars($value)); sort($actual); sort($keys);
        self::need($actual === $keys);
    }
    public static function parse(string $line): stdClass {
        self::need(PHP_INT_SIZE===8 && strlen($line)<=self::MAX_LINE && str_ends_with($line,"\n"));
        $raw=substr($line,0,-1);
        $v=json_decode($raw,false,8,JSON_THROW_ON_ERROR);
        // Accept only compact, lossless JSON spelling as emitted by this profile.
        // Re-encoding rejects duplicates, escapes, whitespace and float spellings.
        self::need(json_encode($v,JSON_THROW_ON_ERROR|JSON_UNESCAPED_SLASHES|JSON_PRESERVE_ZERO_FRACTION)===$raw);
        self::need($v instanceof stdClass && ($v->profile??null)==='mock-serial-v0' && is_bool($v->ok??null));
        if (!$v->ok) {
            self::fields($v,['profile','ok','error']);
            self::need(is_int($v->error)&&$v->error>=1&&$v->error<=7);
            return $v;
        }
        self::fields($v,['profile','ok','durable','sensors','actuators']);
        self::need($v->durable===false&&is_array($v->sensors)&&count($v->sensors)===4&&is_array($v->actuators)&&count($v->actuators)===3);
        $seen=[];
        foreach($v->sensors as $s) {
            self::fields($s,['id','temperature_centi_c','humidity_centi_pct']);
            self::need(is_int($s->id)&&isset(self::SENSORS[$s->id])&&!isset($seen[$s->id]));
            self::need([$s->temperature_centi_c,$s->humidity_centi_pct]===self::SENSORS[$s->id]);
            $seen[$s->id]=true;
        }
        $seen=[];
        foreach($v->actuators as $a) {
            self::fields($a,['id','on','duration_ms']);
            self::need(is_int($a->id)&&$a->id>=0xFFFF2001&&$a->id<=0xFFFF2003&&!isset($seen[$a->id]));
            self::need(is_bool($a->on)&&is_int($a->duration_ms)&&$a->duration_ms>=0&&$a->duration_ms<=600000&&(!$a->on||$a->duration_ms>0));
            $seen[$a->id]=true;
        }
        return $v;
    }
    public static function display(string $line): string {
        $v=self::parse($line);
        if($v->ok) foreach(array_merge($v->sensors,$v->actuators) as $item) $item->id=sprintf('0x%08X',$item->id);
        return json_encode($v,JSON_THROW_ON_ERROR|JSON_UNESCAPED_SLASHES);
    }
}
