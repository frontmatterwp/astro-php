<?php
namespace AstroPHP\Internal\Generated;
final class C683 {
public static function f683($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ((ord($__astroPHP_M[$t0])) === 103);
if ($t1) { break 1; }
C149::f149($l0, 103);
} while (false);
$t2 = $l0 + 292; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = $l0 + 548; $t4 = unpack('V', $__astroPHP_M, $t2)[1]; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
C151::f151(($l2 + 16) & 0xFFFFFFFF, $l0);
$t5 = $l2 + 16; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
$l9 = unpack('P', $__astroPHP_M, $t5)[1];
$t6 = $l2 + 24; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
$t7 = $l0 + 296; $t8 = unpack('P', $__astroPHP_M, $t6)[1]; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
__st64($__astroPHP_M, $t7, $t8);
$t9 = $l0 + 288; $t10 = $l9; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
__st64($__astroPHP_M, $t9, $t10);
C177::f177(($l2 + 8) & 0xFFFFFFFF, $l0, 1);
$t11 = $l2 + 12; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l3 = unpack('V', $__astroPHP_M, $t11)[1];
$t12 = $l2 + 8; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$l4 = ord($__astroPHP_M[$t12]);
C480::f480($l0);
do {
$t13 = $l0 + 553; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$t14 = (__s32((__s8_32(ord($__astroPHP_M[$t13])))) > __s32(4294967295));
if ($t14) { break 1; }
$t15 = $l0 + 536; $t16 = 1; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255);
} while (false);
$t17 = $l0 + 548; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l5 = unpack('V', $__astroPHP_M, $t17)[1];
do {
do {
$t18 = $l0 + 544; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l6 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = $l6 + 8; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l7 = unpack('V', $__astroPHP_M, $t19)[1];
$t20 = $l7 + 16; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l8 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = ($l8 >= 20);
if ($t21) { break 1; }
$l0 = 0;
break 2;
} while (false);
$l0 = 0;
$l8 = (($l8 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t22 = $l7; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$t23 = ($l8 < (unpack('V', $__astroPHP_M, $t22)[1]));
if ($t23) { break 1; }
$t24 = $l7 + 16; $t25 = $l8; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$l0 = $l8;
} while (false);
$l7 = $l0;
$l0 = $l7;
do {
$t26 = $l7;
if ($t26) { break 1; }
$t27 = C1786::f1786($l6, 4, 20);
$l0 = $t27;
} while (false);
do {
$l0 = $l0;
$t28 = $l0;
if ($t28) { break 1; }
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t29 = $l0 + 16; $t30 = 4294967295; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l0 + 8; $t32 = $l4; if ($t31 < 0 || $t31 + 1 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255);
$t33 = $l0 + 4; $t34 = $l5; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l0; $t36 = $l1; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l0 + 12; $t38 = $l3; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
