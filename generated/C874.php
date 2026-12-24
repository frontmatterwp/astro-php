<?php
namespace AstroPHP\Internal\Generated;
final class C874 {
public static function f874($l0, $l1, $l2, $l3) {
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
$l12 = 0;
$l4 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
C887::f887(($l4 + 8) & 0xFFFFFFFF, $l1);
$t0 = $l4 + 12; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l5 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l4 + 8; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$l6 = ord($__astroPHP_M[$t1]);
do {
do {
$t2 = $l1 + 552; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$t3 = ((ord($__astroPHP_M[$t2])) === 1);
if ($t3) { break 1; }
$l7 = 0;
break 2;
} while (false);
$t4 = C629::f629($l1);
$l7 = $t4;
} while (false);
$l8 = $l7;
C884::f884(($l4 + 16) & 0xFFFFFFFF, $l1);
do {
$t5 = $l1 + 296; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
$l7 = ((unpack('P', $__astroPHP_M, $t5)[1]) & 0xFFFFFFFF);
$t6 = (($l7 & 255) !== 141);
if ($t6) { break 1; }
$t7 = $l1 + 288; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
$t8 = $l1 + 548; $t9 = __shru64((unpack('P', $__astroPHP_M, $t7)[1]), 32); if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
C151::f151(($l4 + 32) & 0xFFFFFFFF, $l1);
$t10 = $l4 + 32; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
$l12 = unpack('P', $__astroPHP_M, $t10)[1];
$t11 = $l4 + 40; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
$t12 = $l1 + 296; $t13 = unpack('P', $__astroPHP_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
$t14 = $l1 + 288; $t15 = $l12; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
__st64($__astroPHP_M, $t14, $t15);
} while (false);
do {
do {
do {
$t16 = $l3;
if ($t16) { break 1; }
$t17 = (($l7 & 255) === 141);
if ($t17) { break 2; }
} while (false);
C452::f452($l1, 130);
break 2;
} while (false);
do {
$t18 = $l1 + 296; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$t19 = ((ord($__astroPHP_M[$t18])) === 130);
if ($t19) { break 1; }
C149::f149($l1, 130);
} while (false);
$t20 = $l1 + 292; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = $l1 + 548; $t22 = unpack('V', $__astroPHP_M, $t20)[1]; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
C151::f151(($l4 + 32) & 0xFFFFFFFF, $l1);
$t23 = $l4 + 32; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
$l12 = unpack('P', $__astroPHP_M, $t23)[1];
$t24 = $l4 + 40; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
$t25 = $l1 + 296; $t26 = unpack('P', $__astroPHP_M, $t24)[1]; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
__st64($__astroPHP_M, $t25, $t26);
$t27 = $l1 + 288; $t28 = $l12; if ($t27 < 0 || $t27 + 8 > $__astroPHP_N) __oob($t27);
__st64($__astroPHP_M, $t27, $t28);
} while (false);
$t29 = $l1 + 548; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l9 = unpack('V', $__astroPHP_M, $t29)[1];
do {
do {
$t30 = $l1 + 544; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l10 = unpack('V', $__astroPHP_M, $t30)[1];
$t31 = $l10 + 8; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l3 = unpack('V', $__astroPHP_M, $t31)[1];
$t32 = $l3 + 16; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l11 = unpack('V', $__astroPHP_M, $t32)[1];
$t33 = ($l11 >= 40);
if ($t33) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l11 = (($l11 + 4294967256) & 0xFFFFFFFF) & 4294967292;
$t34 = $l3; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$t35 = ($l11 < (unpack('V', $__astroPHP_M, $t34)[1]));
if ($t35) { break 1; }
$t36 = $l3 + 16; $t37 = $l11; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$l1 = $l11;
} while (false);
$l3 = $l1;
$l1 = $l3;
do {
$t38 = $l3;
if ($t38) { break 1; }
$t39 = C1786::f1786($l10, 4, 40);
$l1 = $t39;
} while (false);
do {
$l1 = $l1;
$t40 = $l1;
if ($t40) { break 1; }
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t41 = $l1 + 4; $t42 = $l9; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroPHP_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroPHP_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l1; $t44 = $l2; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$__astroPHP_M[$t43] = chr($t44 & 255); $__astroPHP_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroPHP_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroPHP_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l1 + 8; $t46 = $l6; if ($t45 < 0 || $t45 + 1 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255);
$t47 = $l1 + 12; $t48 = $l5; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255); $__astroPHP_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroPHP_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroPHP_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l1 + 16; $t50 = $l8; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$__astroPHP_M[$t49] = chr($t50 & 255); $__astroPHP_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroPHP_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroPHP_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = $l1 + 36; $t52 = 4294967295; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$__astroPHP_M[$t51] = chr($t52 & 255); $__astroPHP_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroPHP_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroPHP_M[$t51 + 3] = chr(($t52 >> 24) & 255);
$t53 = $l4 + 16; if ($t53 < 0 || $t53 + 8 > $__astroPHP_N) __oob($t53);
$t54 = $l1 + 20; $t55 = unpack('P', $__astroPHP_M, $t53)[1]; if ($t54 < 0 || $t54 + 8 > $__astroPHP_N) __oob($t54);
__st64($__astroPHP_M, $t54, $t55);
$t56 = $l4 + 24; if ($t56 < 0 || $t56 + 8 > $__astroPHP_N) __oob($t56);
$t57 = $l1 + 28; $t58 = unpack('P', $__astroPHP_M, $t56)[1]; if ($t57 < 0 || $t57 + 8 > $__astroPHP_N) __oob($t57);
__st64($__astroPHP_M, $t57, $t58);
$t59 = $l0 + 4; $t60 = (int)((($l7 & 255) === 141)); if ($t59 < 0 || $t59 + 1 > $__astroPHP_N) __oob($t59);
$__astroPHP_M[$t59] = chr($t60 & 255);
$t61 = $l0; $t62 = $l1; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$__astroPHP_M[$t61] = chr($t62 & 255); $__astroPHP_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroPHP_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroPHP_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$__astroPHP_G0 = ($l4 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
