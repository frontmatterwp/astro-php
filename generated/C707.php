<?php
namespace AstroPHP\Internal\Generated;
final class C707 {
public static function f707($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l4 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
C649::f649($l4, $l0);
$t0 = $l4 + 8; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l5 = ord($__astroPHP_M[$t0]);
$t1 = $l4 + 4; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l6 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l4; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$l7 = ord($__astroPHP_M[$t2]);
$t3 = $l0 + 288; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l8 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l4 + 8; $t5 = 0; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l4 + 44; $t7 = 0; if ($t6 < 0 || $t6 + 2 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255);
$t8 = $l4 + 28; $t9 = 0; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = C542::f542($l0, $l8, $l4, 0, 0, 2, 1, ($l4 + 28) & 0xFFFFFFFF);
$l8 = $t10;
do {
$l9 = $l2 & 255;
$t11 = ($l9 === 0);
if ($t11) { break 1; }
do {
do {
$t12 = ($l9 + 4294967295) & 0xFFFFFFFF;
if ($t12 === 0) { break 1; } elseif ($t12 === 1) { break 2; } else { break 1; }
} while (false);
C620::f620($l0, $l8);
break 2;
} while (false);
C622::f622($l0, $l8);
} while (false);
do {
$t13 = $l3 + 16; if ($t13 < 0 || $t13 + 2 > $__astroPHP_N) __oob($t13);
$t14 = ((((ord($__astroPHP_M[$t13]) | (ord($__astroPHP_M[$t13 + 1]) << 8))) & 61439) === 0);
if ($t14) { break 1; }
C401::f401($l0, $l3, 0, 1);
} while (false);
$t15 = $l0 + 548; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l9 = unpack('V', $__astroPHP_M, $t15)[1];
do {
do {
$t16 = $l0 + 544; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l10 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = $l10 + 8; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l3 = unpack('V', $__astroPHP_M, $t17)[1];
$t18 = $l3 + 16; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l11 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = ($l11 >= 32);
if ($t19) { break 1; }
$l0 = 0;
break 2;
} while (false);
$l0 = 0;
$l11 = (($l11 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t20 = $l3; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = ($l11 < (unpack('V', $__astroPHP_M, $t20)[1]));
if ($t21) { break 1; }
$t22 = $l3 + 16; $t23 = $l11; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$l0 = $l11;
} while (false);
$l3 = $l0;
$l0 = $l3;
do {
$t24 = $l3;
if ($t24) { break 1; }
$t25 = C1786::f1786($l10, 4, 32);
$l0 = $t25;
} while (false);
do {
$l0 = $l0;
$t26 = ($l0 === 0);
if ($t26) { break 1; }
$t27 = $l0 + 31; $t28 = $l5; if ($t27 < 0 || $t27 + 1 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255);
$t29 = $l0 + 29; $t30 = 0; if ($t29 < 0 || $t29 + 2 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255);
$t31 = $l0 + 28; $t32 = $l2; if ($t31 < 0 || $t31 + 1 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255);
$t33 = $l0 + 24; $t34 = 4294967295; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l0 + 20; $t36 = $l8; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l0 + 16; $t38 = 19; if ($t37 < 0 || $t37 + 1 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255);
$t39 = $l0 + 12; $t40 = $l6; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l0 + 8; $t42 = $l7; if ($t41 < 0 || $t41 + 1 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255);
$t43 = $l0 + 4; $t44 = $l9; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$__astroPHP_M[$t43] = chr($t44 & 255); $__astroPHP_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroPHP_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroPHP_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l0; $t46 = $l1; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$__astroPHP_G0 = ($l4 + 48) & 0xFFFFFFFF;
$s0 = $l0;
return $s0;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
