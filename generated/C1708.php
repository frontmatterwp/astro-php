<?php
namespace AstroPHP\Internal\Generated;
final class C1708 {
public static function f1708($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$l3 = 0;
do {
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l4 === 0);
if ($t1) { break 1; }
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = $l1; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l3 = (((unpack('V', $__astroPHP_M, $t2)[1]) - (unpack('V', $__astroPHP_M, $t3)[1])) & 0xFFFFFFFF) >> (2 & 31);
$l3 = (($l3 < $l4)) ? $l3 : $l4;
} while (false);
C114::f114(($l2 + 20) & 0xFFFFFFFF, $l3, 0, 4, 4);
$t4 = $l2 + 24; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l3 = unpack('V', $__astroPHP_M, $t4)[1];
do {
$t5 = $l2 + 20; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = ((unpack('V', $__astroPHP_M, $t5)[1]) === 1);
if ($t6) { break 1; }
$t7 = $l2 + 16; $t8 = 0; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l2 + 28; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = $l2 + 12; $t11 = unpack('V', $__astroPHP_M, $t9)[1]; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l2 + 8; $t13 = $l3; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l1 + 4; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l5 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = $l1; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l6 = unpack('V', $__astroPHP_M, $t15)[1];
$l1 = 0;
do {
$t16 = ($l4 === 0);
if ($t16) { break 1; }
$l1 = (($l5 - $l6) & 0xFFFFFFFF) >> (2 & 31);
$l1 = (($l1 < $l4)) ? $l1 : $l4;
} while (false);
do {
$l1 = $l1;
$t17 = ($l1 <= $l3);
if ($t17) { break 1; }
C1776::f1776(($l2 + 8) & 0xFFFFFFFF, 0, $l1, 4, 4);
} while (false);
$t18 = $l2 + 16; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l7 = unpack('V', $__astroPHP_M, $t18)[1];
do {
do {
$l1 = (($l5 - $l6) & 0xFFFFFFFF) >> (2 & 31);
$l4 = (($l4 < $l1)) ? $l4 : $l1;
$t19 = $l4;
if ($t19) { break 1; }
$l4 = $l7;
break 2;
} while (false);
$t20 = $l2 + 12; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l8 = unpack('V', $__astroPHP_M, $t20)[1];
$l9 = $l4 & 3;
do {
do {
$t21 = ($l4 >= 4);
if ($t21) { break 1; }
$l1 = $l7;
$l3 = 0;
break 2;
} while (false);
$l10 = (0 - ($l4 & 4294967292)) & 0xFFFFFFFF;
$l11 = ($l8 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l5 = 0;
$l1 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l1;
$l4 = ($l11 + $l3) & 0xFFFFFFFF;
$l1 = ($l6 + $l3) & 0xFFFFFFFF;
$t22 = $l1; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$t23 = $l4; $t24 = unpack('V', $__astroPHP_M, $t22)[1]; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = (($l1 + 4) & 0xFFFFFFFF); if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$t26 = (($l4 + 4) & 0xFFFFFFFF); $t27 = unpack('V', $__astroPHP_M, $t25)[1]; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = (($l1 + 8) & 0xFFFFFFFF); if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$t29 = (($l4 + 8) & 0xFFFFFFFF); $t30 = unpack('V', $__astroPHP_M, $t28)[1]; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = (($l1 + 12) & 0xFFFFFFFF); if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = (($l4 + 12) & 0xFFFFFFFF); $t33 = unpack('V', $__astroPHP_M, $t31)[1]; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$l4 = ($l5 + 4294967292) & 0xFFFFFFFF;
$l5 = $l4;
$l1 = ($l3 + 16) & 0xFFFFFFFF;
$t34 = ($l10 !== $l4);
if ($t34) { continue 1; }
break;
}
$l1 = ($l7 - $l4) & 0xFFFFFFFF;
do {
$t35 = $l9;
if ($t35) { break 1; }
$l4 = $l1;
break 3;
} while (false);
$l1 = $l1;
$l3 = (0 - $l4) & 0xFFFFFFFF;
} while (false);
$l5 = $l1;
$l10 = ($l5 + $l9) & 0xFFFFFFFF;
$l4 = $l9;
$l1 = ($l6 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l3 = ($l8 + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
$l1 = $l1;
$t36 = $l1; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$t37 = $l3; $t38 = unpack('V', $__astroPHP_M, $t36)[1]; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$l5 = ($l4 + 4294967295) & 0xFFFFFFFF;
$l4 = $l5;
$l1 = ($l1 + 4) & 0xFFFFFFFF;
$l3 = ($l3 + 4) & 0xFFFFFFFF;
$t39 = $l5;
if ($t39) { continue 1; }
break;
}
$l4 = $l10;
} while (false);
$t40 = $l2 + 8; if ($t40 < 0 || $t40 + 8 > $__astroPHP_N) __oob($t40);
$t41 = $l0; $t42 = unpack('P', $__astroPHP_M, $t40)[1]; if ($t41 < 0 || $t41 + 8 > $__astroPHP_N) __oob($t41);
__st64($__astroPHP_M, $t41, $t42);
$t43 = $l0 + 8; $t44 = $l4; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$__astroPHP_M[$t43] = chr($t44 & 255); $__astroPHP_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroPHP_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroPHP_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
return;
} while (false);
$t45 = $l2 + 28; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
C1851::f1851($l3, unpack('V', $__astroPHP_M, $t45)[1]);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
