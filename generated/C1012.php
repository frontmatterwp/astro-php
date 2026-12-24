<?php
namespace AstroPHP\Internal\Generated;
final class C1012 {
public static function f1012($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
do {
do {
$t0 = ((($l2 + 4294967294) & 0xFFFFFFFF) >= 35);
if ($t0) { break 1; }
do {
do {
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = ((unpack('V', $__astroPHP_M, $t1)[1]) === 4294967295);
if ($t2) { break 1; }
$t3 = $l1 + 8; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l4 = (int)(((unpack('V', $__astroPHP_M, $t3)[1]) === 0));
break 2;
} while (false);
$t4 = $l1 + 4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l4 = (unpack('V', $__astroPHP_M, $t4)[1]) ^ 1;
} while (false);
do {
do {
$t5 = $l4;
if ($t5) { break 1; }
C1009::f1009(($l3 + 4) & 0xFFFFFFFF, $l1, $l2);
do {
$t6 = $l3 + 12; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l5 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = ($l5 === 0);
if ($t7) { break 1; }
$t8 = $l3 + 8; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l6 = unpack('V', $__astroPHP_M, $t8)[1];
$l7 = $l6;
do {
$l1 = $l5 & 3;
$t9 = ($l1 === 0);
if ($t9) { break 1; }
$l4 = $l1;
$l1 = $l6;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = $l1;
$t10 = $l1; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$l2 = ord($__astroPHP_M[$t10]);
$t11 = $l1; $t12 = (($l2 < 10)) ? ($l2 | 48) : (($l2 + 87) & 0xFFFFFFFF); if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255);
$l2 = ($l4 + 4294967295) & 0xFFFFFFFF;
$l4 = $l2;
$l7 = ($l1 + 1) & 0xFFFFFFFF;
$l1 = $l7;
$l7 = $l7;
$t13 = $l2;
if ($t13) { continue 1; }
break;
}
} while (false);
$l1 = $l7;
$t14 = ($l5 < 4);
if ($t14) { break 1; }
$l4 = ($l6 + $l5) & 0xFFFFFFFF;
$l1 = $l1;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = $l1;
$t15 = $l1; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$l2 = ord($__astroPHP_M[$t15]);
$t16 = $l1; $t17 = (($l2 < 10)) ? ($l2 | 48) : (($l2 + 87) & 0xFFFFFFFF); if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255);
$l2 = ($l1 + 1) & 0xFFFFFFFF;
$t18 = $l2; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$t19 = $l2;
$l2 = ord($__astroPHP_M[$t18]);
$t20 = $t19; $t21 = (($l2 < 10)) ? ($l2 | 48) : (($l2 + 87) & 0xFFFFFFFF); if ($t20 < 0 || $t20 + 1 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255);
$l2 = ($l1 + 2) & 0xFFFFFFFF;
$t22 = $l2; if ($t22 < 0 || $t22 + 1 > $__astroPHP_N) __oob($t22);
$t23 = $l2;
$l2 = ord($__astroPHP_M[$t22]);
$t24 = $t23; $t25 = (($l2 < 10)) ? ($l2 | 48) : (($l2 + 87) & 0xFFFFFFFF); if ($t24 < 0 || $t24 + 1 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255);
$l2 = ($l1 + 3) & 0xFFFFFFFF;
$t26 = $l2; if ($t26 < 0 || $t26 + 1 > $__astroPHP_N) __oob($t26);
$t27 = $l2;
$l2 = ord($__astroPHP_M[$t26]);
$t28 = $t27; $t29 = (($l2 < 10)) ? ($l2 | 48) : (($l2 + 87) & 0xFFFFFFFF); if ($t28 < 0 || $t28 + 1 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255);
$l2 = ($l1 + 4) & 0xFFFFFFFF;
$l1 = $l2;
$t30 = ($l2 !== $l4);
if ($t30) { continue 1; }
break;
}
} while (false);
$t31 = $l3 + 12; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = $l0 + 8; $t33 = unpack('V', $__astroPHP_M, $t31)[1]; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l3 + 4; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
$t35 = $l0; $t36 = unpack('P', $__astroPHP_M, $t34)[1]; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
__st64($__astroPHP_M, $t35, $t36);
break 2;
} while (false);
C87::f87();
$t37 = C83::f83(1, 1);
$l1 = $t37;
$t38 = ($l1 === 0);
if ($t38) { break 3; }
$t39 = $l0 + 8; $t40 = 1; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l0 + 4; $t42 = $l1; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroPHP_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroPHP_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l0; $t44 = 1; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$__astroPHP_M[$t43] = chr($t44 & 255); $__astroPHP_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroPHP_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroPHP_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l1; $t46 = 48; if ($t45 < 0 || $t45 + 1 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255);
} while (false);
$__astroPHP_G0 = ($l3 + 16) & 0xFFFFFFFF;
return;
} while (false);
C1871::f1871(1106108, 63, 1106140);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1855::f1855(1, 1);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
