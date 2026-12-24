<?php
namespace AstroPHP\Internal\Generated;
final class C501 {
public static function f501($l0, $l1) {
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
$l11 = 0.0;
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l9 = unpack('P', $__astroPHP_M, $t0)[1];
$l3 = ($l9 & 0xFFFFFFFF);
$l4 = (($l3 & 255) + 4294967147) & 0xFFFFFFFF;
$t1 = ($l4 > 6);
if ($t1) { break 1; }
$l9 = $l9 & 4294967296;
$t2 = $l1 + 304; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = $l1 + 288; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
$l10 = unpack('P', $__astroPHP_M, $t3)[1];
$l5 = ($l10 & 0xFFFFFFFF);
$l6 = ((unpack('V', $__astroPHP_M, $t2)[1]) + $l5) & 0xFFFFFFFF;
$l7 = ((__shru64($l10, 32)) & 0xFFFFFFFF);
$l8 = ($l7 - $l5) & 0xFFFFFFFF;
do {
do {
$t4 = ((((1 << ($l4 & 31)) & 0xFFFFFFFF) & 29) === 0);
if ($t4) { break 1; }
C502::f502($l2, $l6, $l8, $l3, (int)(($l9 !== 0)));
break 2;
} while (false);
C503::f503($l2, $l6, $l8, (int)(($l9 !== 0)));
} while (false);
do {
do {
$t5 = $l2; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = ((unpack('V', $__astroPHP_M, $t5)[1]) !== 1);
if ($t6) { break 1; }
$t7 = $l2 + 4; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = $l2 + 8; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = C504::f504(unpack('V', $__astroPHP_M, $t7)[1], unpack('V', $__astroPHP_M, $t8)[1], $l5, $l7);
C144::f144($l1, $t9);
$l11 = 0.0;
break 2;
} while (false);
$t10 = $l2 + 8; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
$l11 = unpack('e', $__astroPHP_M, $t10)[1];
} while (false);
$l11 = $l11;
$l4 = 1;
do {
do {
do {
do {
do {
do {
do {
do {
$t11 = (($l3 & 255) + 4294967147) & 0xFFFFFFFF;
if ($t11 === 0) { break 7; } elseif ($t11 === 1) { break 2; } elseif ($t11 === 2) { break 3; } elseif ($t11 === 3) { break 4; } elseif ($t11 === 4) { break 5; } elseif ($t11 === 5) { break 6; } elseif ($t11 === 6) { break 6; } else { break 1; }
} while (false);
C138::f138($l1);
$t12 = $l1 + 544; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
C1600::f1600($l0, unpack('V', $__astroPHP_M, $t12)[1]);
break 7;
} while (false);
$l4 = 0;
break 5;
} while (false);
$l4 = 2;
break 4;
} while (false);
$l4 = 3;
break 3;
} while (false);
$l4 = 4;
break 2;
} while (false);
$l4 = (int)((($l11 - (__ftrunc($l11))) == (0.0)));
} while (false);
$l4 = $l4;
do {
$t13 = $l1 + 296; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
$t14 = (((((((unpack('P', $__astroPHP_M, $t13)[1]) & 0xFFFFFFFF)) + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t14) { break 1; }
$t15 = $l1 + 298; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$t16 = (((ord($__astroPHP_M[$t15])) & 1) === 0);
if ($t16) { break 1; }
$t17 = $l1 + 288; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
$l9 = unpack('P', $__astroPHP_M, $t17)[1];
C150::f150($l1, ($l9 & 0xFFFFFFFF), ((__shru64($l9, 32)) & 0xFFFFFFFF));
} while (false);
$t18 = $l1 + 292; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = $l1 + 548; $t20 = unpack('V', $__astroPHP_M, $t18)[1]; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
C151::f151(($l2 + 16) & 0xFFFFFFFF, $l1);
$t21 = $l2 + 16; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
$l9 = unpack('P', $__astroPHP_M, $t21)[1];
$t22 = $l2 + 24; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
$t23 = $l1 + 296; $t24 = unpack('P', $__astroPHP_M, $t22)[1]; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
__st64($__astroPHP_M, $t23, $t24);
$t25 = $l1 + 288; $t26 = $l9; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
__st64($__astroPHP_M, $t25, $t26);
$t27 = $l0 + 28; $t28 = $l4; if ($t27 < 0 || $t27 + 1 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255);
$t29 = $l0 + 24; $t30 = 4294967295; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l0 + 20; $t32 = $l8; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroPHP_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroPHP_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l0 + 16; $t34 = $l6; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l0 + 8; $t36 = $l11; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
__stb($__astroPHP_M, $t35, pack('e', $t36));
$t37 = $l0 + 4; $t38 = $l7; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l0; $t40 = $l5; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
return;
} while (false);
C1867::f1867(1078912, 40, 1080104);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
