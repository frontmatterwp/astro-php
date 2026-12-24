<?php
namespace AstroPHP\Internal\Generated;
final class C1846 {
public static function f1846($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l3 = 0;
$l4 = 0;
do {
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
$t1 = 0 + 1173781; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$l3 = ord($__astroPHP_M[$t1]);
$t2 = 0 + 1173781; $t3 = 1; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255);
$l4 = 1173792;
$t4 = (1179648 <= 1173792);
if ($t4) { break 1; }
$t5 = ($l2 > ((1179648 - 1173792) & 0xFFFFFFFF));
if ($t5) { break 1; }
$t6 = $l3 & 255;
if ($t6) { break 1; }
$l2 = (1179648 - 1173792) & 0xFFFFFFFF;
break 2;
} while (false);
$l4 = 0;
do {
$l2 = (($l2 >> (16 & 31)) + ((int)((($l2 & 65535) !== 0)))) & 0xFFFFFFFF;
$t7 = __grow($__astroPHP_M, $l2);
$l3 = $t7;
$t8 = ($l3 !== 4294967295);
if ($t8) { break 1; }
$l2 = 0;
break 2;
} while (false);
$l2 = ($l2 << (16 & 31)) & 0xFFFFFFFF;
$l4 = ($l3 << (16 & 31)) & 0xFFFFFFFF;
$l2 = (($l4 === ((0 - $l2) & 0xFFFFFFFF))) ? (($l2 + 4294967280) & 0xFFFFFFFF) : $l2;
} while (false);
$t9 = $l0 + 8; $t10 = 0; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l0 + 4; $t12 = $l2; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0; $t14 = $l4; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
