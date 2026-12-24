<?php
namespace AstroPHP\Internal\Generated;
final class C1776 {
public static function f1776($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l5 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l5;
do {
do {
$t0 = $l4;
if ($t0) { break 1; }
$l6 = 0;
break 2;
} while (false);
$l6 = 0;
$l1 = ($l2 + $l1) & 0xFFFFFFFF;
$t1 = ($l1 < $l2);
if ($t1) { break 1; }
$l7 = (($l4 === 1)) ? 8 : ((($l4 < 1025)) ? 4 : 1);
$t2 = $l0; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l6 = ((unpack('V', $__astroPHP_M, $t2)[1]) << (1 & 31)) & 0xFFFFFFFF;
$l6 = (($l6 > $l1)) ? $l6 : $l1;
$l7 = (($l7 > $l6)) ? $l7 : $l6;
C107::f107(($l5 + 4) & 0xFFFFFFFF, $l0, $l7, $l3, $l4);
do {
$t3 = $l5 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = ((unpack('V', $__astroPHP_M, $t3)[1]) !== 1);
if ($t4) { break 1; }
$t5 = $l5 + 12; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l7 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l5 + 8; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l6 = unpack('V', $__astroPHP_M, $t6)[1];
break 2;
} while (false);
$t7 = $l5 + 8; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l4 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l0; $t9 = $l7; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l0 + 4; $t11 = $l4; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$l6 = 4294967295;
} while (false);
$l4 = $l7;
do {
$l7 = $l6;
$t12 = ($l7 === 4294967295);
if ($t12) { break 1; }
C1851::f1851($l7, $l4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroPHP_G0 = ($l5 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
