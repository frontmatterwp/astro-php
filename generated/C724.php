<?php
namespace AstroPHP\Internal\Generated;
final class C724 {
public static function f724($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
C87::f87();
do {
do {
do {
$t0 = C83::f83(88, 4);
$l3 = $t0;
$t1 = ($l3 === 0);
if ($t1) { break 1; }
$t2 = $l3 + 84; $t3 = 2; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255);
$t4 = $l3 + 72; $t5 = 4294967294; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l3 + 60; $t7 = 4294967294; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l3 + 48; $t9 = 4294967294; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l3 + 36; $t11 = 4294967294; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l3 + 24; $t13 = 4294967294; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l3 + 8; $t15 = -4294967274; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
__st64($__astroPHP_M, $t14, $t15);
$t16 = $l3 + 4; $t17 = 1085409; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l3; $t19 = 4294967295; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
C114::f114(($l2 + 12) & 0xFFFFFFFF, 40, 0, 1, 1);
$t20 = $l2 + 16; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l4 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = $l2 + 12; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = ((unpack('V', $__astroPHP_M, $t21)[1]) === 1);
if ($t22) { break 2; }
$t23 = $l2 + 20; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l5 = unpack('V', $__astroPHP_M, $t23)[1];
$t24 = 0 + 1085463; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
$t25 = $l5 + 32; $t26 = unpack('P', $__astroPHP_M, $t24)[1]; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
__st64($__astroPHP_M, $t25, $t26);
$t27 = 0 + 1085455; if ($t27 < 0 || $t27 + 8 > $__astroPHP_N) __oob($t27);
$t28 = $l5 + 24; $t29 = unpack('P', $__astroPHP_M, $t27)[1]; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
__st64($__astroPHP_M, $t28, $t29);
$t30 = 0 + 1085447; if ($t30 < 0 || $t30 + 8 > $__astroPHP_N) __oob($t30);
$t31 = $l5 + 16; $t32 = unpack('P', $__astroPHP_M, $t30)[1]; if ($t31 < 0 || $t31 + 8 > $__astroPHP_N) __oob($t31);
__st64($__astroPHP_M, $t31, $t32);
$t33 = 0 + 1085439; if ($t33 < 0 || $t33 + 8 > $__astroPHP_N) __oob($t33);
$t34 = $l5 + 8; $t35 = unpack('P', $__astroPHP_M, $t33)[1]; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
__st64($__astroPHP_M, $t34, $t35);
$t36 = 0 + 1085431; if ($t36 < 0 || $t36 + 8 > $__astroPHP_N) __oob($t36);
$t37 = $l5; $t38 = unpack('P', $__astroPHP_M, $t36)[1]; if ($t37 < 0 || $t37 + 8 > $__astroPHP_N) __oob($t37);
__st64($__astroPHP_M, $t37, $t38);
$t39 = $l2 + 44; $t40 = 40; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l2 + 40; $t42 = $l5; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroPHP_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroPHP_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l2 + 36; $t44 = $l4; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$__astroPHP_M[$t43] = chr($t44 & 255); $__astroPHP_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroPHP_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroPHP_M[$t43 + 3] = chr(($t44 >> 24) & 255);
C1737::f1737(($l2 + 12) & 0xFFFFFFFF, ($l2 + 36) & 0xFFFFFFFF, $l0, $l1);
C87::f87();
$t45 = C83::f83(24, 4);
$l5 = $t45;
$t46 = ($l5 === 0);
if ($t46) { break 3; }
$t47 = $l2 + 28; if ($t47 < 0 || $t47 + 8 > $__astroPHP_N) __oob($t47);
$t48 = $l5 + 16; $t49 = unpack('P', $__astroPHP_M, $t47)[1]; if ($t48 < 0 || $t48 + 8 > $__astroPHP_N) __oob($t48);
__st64($__astroPHP_M, $t48, $t49);
$t50 = $l2 + 20; if ($t50 < 0 || $t50 + 8 > $__astroPHP_N) __oob($t50);
$t51 = $l5 + 8; $t52 = unpack('P', $__astroPHP_M, $t50)[1]; if ($t51 < 0 || $t51 + 8 > $__astroPHP_N) __oob($t51);
__st64($__astroPHP_M, $t51, $t52);
$t53 = $l2 + 12; if ($t53 < 0 || $t53 + 8 > $__astroPHP_N) __oob($t53);
$t54 = $l5; $t55 = unpack('P', $__astroPHP_M, $t53)[1]; if ($t54 < 0 || $t54 + 8 > $__astroPHP_N) __oob($t54);
__st64($__astroPHP_M, $t54, $t55);
do {
$l1 = ($l3 + 12) & 0xFFFFFFFF;
$t56 = $l1; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$t57 = ((unpack('V', $__astroPHP_M, $t56)[1]) === 4294967295);
if ($t57) { break 1; }
C1765::f1765($l1);
C1763::f1763($l1);
} while (false);
$t58 = $l3 + 20; $t59 = 1; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255); $__astroPHP_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroPHP_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroPHP_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l3 + 16; $t61 = $l5; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$__astroPHP_M[$t60] = chr($t61 & 255); $__astroPHP_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroPHP_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroPHP_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l3 + 12; $t63 = 1; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$__astroPHP_M[$t62] = chr($t63 & 255); $__astroPHP_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroPHP_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroPHP_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = C1634::f1634($l3, 1085471, 87);
$l3 = $t64;
$__astroPHP_G0 = ($l2 + 48) & 0xFFFFFFFF;
$s0 = $l3;
return $s0;
} while (false);
C1855::f1855(4, 88);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t65 = $l2 + 20; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
C1851::f1851($l4, unpack('V', $__astroPHP_M, $t65)[1]);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1855::f1855(4, 24);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
