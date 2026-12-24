<?php
namespace AstroPHP\Internal\Generated;
final class C1719 {
public static function f1719($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = 0;
do {
$t0 = $l0 + 20; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l4 = (int)(($l3 >= (unpack('V', $__astroPHP_M, $t1)[1])));
$t2 = $l4;
if ($t2) { break 1; }
$t3 = $l0 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = (((unpack('V', $__astroPHP_M, $t3)[1]) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l2 = (int)(($l1 === (unpack('V', $__astroPHP_M, $t4)[1])));
} while (false);
do {
$l2 = $l2;
$t5 = ($l2 === 0);
if ($t5) { break 1; }
$t6 = $l4;
if ($t6) { break 1; }
$l1 = 1;
do {
$t7 = $l0 + 4; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = (((unpack('V', $__astroPHP_M, $t7)[1]) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l4 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = ($l4 < 128);
if ($t9) { break 1; }
$l1 = 2;
$t10 = ($l4 < 2048);
if ($t10) { break 1; }
$l1 = (($l4 < 65536)) ? 3 : 4;
} while (false);
$t11 = $l0 + 20; $t12 = ($l3 + 1) & 0xFFFFFFFF; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0 + 24; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = $l0 + 24; $t15 = ((unpack('V', $__astroPHP_M, $t13)[1]) + $l1) & 0xFFFFFFFF; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
return $l2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
