<?php
namespace AstroPHP\Internal\Generated;
final class C693 {
public static function f693($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
do {
do {
$t0 = $l0 + 552; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ((ord($__astroPHP_M[$t0])) === 1);
if ($t1) { break 1; }
$l2 = 0;
break 2;
} while (false);
do {
$t2 = $l0 + 296; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$t3 = ((ord($__astroPHP_M[$t2])) === 72);
if ($t3) { break 1; }
$l2 = 0;
break 2;
} while (false);
$t4 = $l0 + 72; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
$t5 = $l1 + 24; $t6 = unpack('P', $__astroPHP_M, $t4)[1]; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
__st64($__astroPHP_M, $t5, $t6);
$t7 = $l0 + 64; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
$t8 = $l1 + 16; $t9 = unpack('P', $__astroPHP_M, $t7)[1]; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
__st64($__astroPHP_M, $t8, $t9);
$t10 = $l0 + 56; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = $l1 + 44; $t12 = unpack('V', $__astroPHP_M, $t10)[1]; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0 + 206; if ($t13 < 0 || $t13 + 2 > $__astroPHP_N) __oob($t13);
$t14 = $l1 + 52; $t15 = (ord($__astroPHP_M[$t13]) | (ord($__astroPHP_M[$t13 + 1]) << 8)); if ($t14 < 0 || $t14 + 2 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255);
$t16 = $l0 + 36; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = $l1 + 48; $t18 = unpack('V', $__astroPHP_M, $t16)[1]; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0 + 160; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l2 = unpack('V', $__astroPHP_M, $t19)[1];
$t20 = $l1 + 36; $t21 = $l2; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l1 + 32; $t23 = ($l2) ? 2147483649 : 2147483648; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
C151::f151($l1, $l0);
C207::f207($l0, ($l1 + 16) & 0xFFFFFFFF);
do {
do {
do {
$t24 = $l1 + 8; if ($t24 < 0 || $t24 + 1 > $__astroPHP_N) __oob($t24);
$l2 = ord($__astroPHP_M[$t24]);
$t25 = ($l2 === 109);
if ($t25) { break 1; }
$t26 = ($l2 === 143);
if ($t26) { break 1; }
$t27 = ($l2 === 4);
if ($t27) { break 2; }
$t28 = (((($l2 + 4294967257) & 0xFFFFFFFF) & 255) < 41);
if ($t28) { break 2; }
$l2 = 0;
break 4;
} while (false);
do {
$t29 = $l0 + 296; if ($t29 < 0 || $t29 + 8 > $__astroPHP_N) __oob($t29);
$t30 = (((((((unpack('P', $__astroPHP_M, $t29)[1]) & 0xFFFFFFFF)) + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t30) { break 1; }
$t31 = $l0 + 298; if ($t31 < 0 || $t31 + 1 > $__astroPHP_N) __oob($t31);
$t32 = (((ord($__astroPHP_M[$t31])) & 1) === 0);
if ($t32) { break 1; }
$t33 = $l0 + 288; if ($t33 < 0 || $t33 + 8 > $__astroPHP_N) __oob($t33);
$l3 = unpack('P', $__astroPHP_M, $t33)[1];
C150::f150($l0, ($l3 & 0xFFFFFFFF), ((__shru64($l3, 32)) & 0xFFFFFFFF));
} while (false);
$t34 = $l0 + 292; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$t35 = $l0 + 548; $t36 = unpack('V', $__astroPHP_M, $t34)[1]; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
C151::f151(($l1 + 16) & 0xFFFFFFFF, $l0);
$t37 = $l1 + 16; if ($t37 < 0 || $t37 + 8 > $__astroPHP_N) __oob($t37);
$l3 = unpack('P', $__astroPHP_M, $t37)[1];
$t38 = $l1 + 24; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
$l4 = unpack('P', $__astroPHP_M, $t38)[1];
break 2;
} while (false);
do {
$t39 = ($l2 !== 40);
if ($t39) { break 1; }
$l2 = 0;
$t40 = C213::f213($l0);
$t41 = ($t40 === 0);
if ($t41) { break 3; }
} while (false);
do {
$t42 = $l0 + 296; if ($t42 < 0 || $t42 + 8 > $__astroPHP_N) __oob($t42);
$t43 = (((((((unpack('P', $__astroPHP_M, $t42)[1]) & 0xFFFFFFFF)) + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t43) { break 1; }
$t44 = $l0 + 298; if ($t44 < 0 || $t44 + 1 > $__astroPHP_N) __oob($t44);
$t45 = (((ord($__astroPHP_M[$t44])) & 1) === 0);
if ($t45) { break 1; }
$t46 = $l0 + 288; if ($t46 < 0 || $t46 + 8 > $__astroPHP_N) __oob($t46);
$l3 = unpack('P', $__astroPHP_M, $t46)[1];
C150::f150($l0, ($l3 & 0xFFFFFFFF), ((__shru64($l3, 32)) & 0xFFFFFFFF));
} while (false);
$t47 = $l0 + 292; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$t48 = $l0 + 548; $t49 = unpack('V', $__astroPHP_M, $t47)[1]; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255); $__astroPHP_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroPHP_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroPHP_M[$t48 + 3] = chr(($t49 >> 24) & 255);
C151::f151(($l1 + 16) & 0xFFFFFFFF, $l0);
$t50 = $l1 + 16; if ($t50 < 0 || $t50 + 8 > $__astroPHP_N) __oob($t50);
$l3 = unpack('P', $__astroPHP_M, $t50)[1];
$t51 = $l1 + 24; if ($t51 < 0 || $t51 + 8 > $__astroPHP_N) __oob($t51);
$l4 = unpack('P', $__astroPHP_M, $t51)[1];
} while (false);
$t52 = $l0 + 288; $t53 = $l3; if ($t52 < 0 || $t52 + 8 > $__astroPHP_N) __oob($t52);
__st64($__astroPHP_M, $t52, $t53);
$t54 = $l0 + 296; $t55 = $l4; if ($t54 < 0 || $t54 + 8 > $__astroPHP_N) __oob($t54);
__st64($__astroPHP_M, $t54, $t55);
$l2 = 1;
} while (false);
$__astroPHP_G0 = ($l1 + 64) & 0xFFFFFFFF;
return $l2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
