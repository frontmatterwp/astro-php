<?php
namespace AstroPHP\Internal\Generated;
final class C682 {
public static function f682($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ((ord($__astroPHP_M[$t0])) === 50);
if ($t1) { break 1; }
C149::f149($l0, 50);
} while (false);
do {
$t2 = $l0 + 298; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$t3 = ((ord($__astroPHP_M[$t2])) !== 1);
if ($t3) { break 1; }
$t4 = $l0 + 288; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
$l7 = unpack('P', $__astroPHP_M, $t4)[1];
C150::f150($l0, ($l7 & 0xFFFFFFFF), ((__shru64($l7, 32)) & 0xFFFFFFFF));
} while (false);
$t5 = $l0 + 292; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l0 + 548; $t7 = unpack('V', $__astroPHP_M, $t5)[1]; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
C151::f151($l2, $l0);
$t8 = $l2; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$l7 = unpack('P', $__astroPHP_M, $t8)[1];
$t9 = $l2 + 8; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$l8 = unpack('P', $__astroPHP_M, $t9)[1];
$t10 = $l0 + 296; $t11 = $l8; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$t12 = $l0 + 288; $t13 = $l7; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
do {
$t14 = (((($l8 & 0xFFFFFFFF)) & 255) === 62);
if ($t14) { break 1; }
C149::f149($l0, 62);
} while (false);
do {
$t15 = $l0 + 298; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$t16 = ((ord($__astroPHP_M[$t15])) !== 1);
if ($t16) { break 1; }
$t17 = $l0 + 288; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
$l7 = unpack('P', $__astroPHP_M, $t17)[1];
C150::f150($l0, ($l7 & 0xFFFFFFFF), ((__shru64($l7, 32)) & 0xFFFFFFFF));
} while (false);
$t18 = $l0 + 292; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = $l0 + 548; $t20 = unpack('V', $__astroPHP_M, $t18)[1]; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
C151::f151($l2, $l0);
$t21 = $l2; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
$l7 = unpack('P', $__astroPHP_M, $t21)[1];
$t22 = $l2 + 8; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
$t23 = $l0 + 296; $t24 = unpack('P', $__astroPHP_M, $t22)[1]; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
__st64($__astroPHP_M, $t23, $t24);
$t25 = $l0 + 288; $t26 = $l7; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
__st64($__astroPHP_M, $t25, $t26);
C515::f515($l2, $l0);
C480::f480($l0);
do {
$t27 = $l0 + 553; if ($t27 < 0 || $t27 + 1 > $__astroPHP_N) __oob($t27);
$t28 = (__s32((__s8_32(ord($__astroPHP_M[$t27])))) > __s32(4294967295));
if ($t28) { break 1; }
$t29 = $l0 + 536; $t30 = 1; if ($t29 < 0 || $t29 + 1 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255);
} while (false);
$t31 = $l0 + 548; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l3 = unpack('V', $__astroPHP_M, $t31)[1];
do {
do {
$t32 = $l0 + 544; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l4 = unpack('V', $__astroPHP_M, $t32)[1];
$t33 = $l4 + 8; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$l5 = unpack('V', $__astroPHP_M, $t33)[1];
$t34 = $l5 + 16; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l6 = unpack('V', $__astroPHP_M, $t34)[1];
$t35 = ($l6 >= 36);
if ($t35) { break 1; }
$l0 = 0;
break 2;
} while (false);
$l0 = 0;
$l6 = (($l6 + 4294967260) & 0xFFFFFFFF) & 4294967292;
$t36 = $l5; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$t37 = ($l6 < (unpack('V', $__astroPHP_M, $t36)[1]));
if ($t37) { break 1; }
$t38 = $l5 + 16; $t39 = $l6; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$l0 = $l6;
} while (false);
$l5 = $l0;
$l0 = $l5;
do {
$t40 = $l5;
if ($t40) { break 1; }
$t41 = C1786::f1786($l4, 4, 36);
$l0 = $t41;
} while (false);
do {
$l0 = $l0;
$t42 = $l0;
if ($t42) { break 1; }
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t43 = $l0 + 4; $t44 = $l3; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$__astroPHP_M[$t43] = chr($t44 & 255); $__astroPHP_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroPHP_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroPHP_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l0; $t46 = $l1; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l0 + 32; $t48 = 4294967295; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255); $__astroPHP_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroPHP_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroPHP_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l2; if ($t49 < 0 || $t49 + 8 > $__astroPHP_N) __oob($t49);
$t50 = $l0 + 8; $t51 = unpack('P', $__astroPHP_M, $t49)[1]; if ($t50 < 0 || $t50 + 8 > $__astroPHP_N) __oob($t50);
__st64($__astroPHP_M, $t50, $t51);
$t52 = $l2 + 8; if ($t52 < 0 || $t52 + 8 > $__astroPHP_N) __oob($t52);
$t53 = $l0 + 16; $t54 = unpack('P', $__astroPHP_M, $t52)[1]; if ($t53 < 0 || $t53 + 8 > $__astroPHP_N) __oob($t53);
__st64($__astroPHP_M, $t53, $t54);
$t55 = $l2 + 16; if ($t55 < 0 || $t55 + 8 > $__astroPHP_N) __oob($t55);
$t56 = $l0 + 24; $t57 = unpack('P', $__astroPHP_M, $t55)[1]; if ($t56 < 0 || $t56 + 8 > $__astroPHP_N) __oob($t56);
__st64($__astroPHP_M, $t56, $t57);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
