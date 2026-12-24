<?php
namespace AstroPHP\Internal\Generated;
final class C220 {
public static function f220($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
do {
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$t1 = (((((((unpack('P', $__astroPHP_M, $t0)[1]) & 0xFFFFFFFF)) + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t1) { break 1; }
$t2 = $l0 + 298; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$t3 = (((ord($__astroPHP_M[$t2])) & 1) === 0);
if ($t3) { break 1; }
$t4 = $l0 + 288; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
$l3 = unpack('P', $__astroPHP_M, $t4)[1];
C150::f150($l0, ($l3 & 0xFFFFFFFF), ((__shru64($l3, 32)) & 0xFFFFFFFF));
} while (false);
$t5 = $l0 + 292; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l0 + 548; $t7 = unpack('V', $__astroPHP_M, $t5)[1]; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
C151::f151($l1, $l0);
$t8 = $l1; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$l3 = unpack('P', $__astroPHP_M, $t8)[1];
$t9 = $l1 + 8; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$l4 = unpack('P', $__astroPHP_M, $t9)[1];
$t10 = $l0 + 296; $t11 = $l4; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$t12 = $l0 + 288; $t13 = $l3; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
do {
do {
do {
do {
$l2 = ($l4 & 0xFFFFFFFF);
$t14 = (($l2 & 255) + 4294967184) & 0xFFFFFFFF;
if ($t14 === 0) { break 2; } elseif ($t14 === 1) { break 1; } elseif ($t14 === 2) { break 1; } elseif ($t14 === 3) { break 1; } elseif ($t14 === 4) { break 1; } elseif ($t14 === 5) { break 1; } elseif ($t14 === 6) { break 1; } elseif ($t14 === 7) { break 1; } elseif ($t14 === 8) { break 1; } elseif ($t14 === 9) { break 1; } elseif ($t14 === 10) { break 1; } elseif ($t14 === 11) { break 2; } else { break 1; }
} while (false);
do {
$t15 = (($l2 & 255) !== 65);
if ($t15) { break 1; }
do {
$t16 = $l0 + 298; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$t17 = ((ord($__astroPHP_M[$t16])) !== 1);
if ($t17) { break 1; }
C150::f150($l0, ($l3 & 0xFFFFFFFF), ((__shru64($l3, 32)) & 0xFFFFFFFF));
} while (false);
$t18 = $l0 + 292; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = $l0 + 548; $t20 = unpack('V', $__astroPHP_M, $t18)[1]; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
C151::f151($l1, $l0);
$t21 = $l1; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
$l3 = unpack('P', $__astroPHP_M, $t21)[1];
$t22 = $l1 + 8; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
$t23 = $l0 + 296; $t24 = unpack('P', $__astroPHP_M, $t22)[1]; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
__st64($__astroPHP_M, $t23, $t24);
$t25 = $l0 + 288; $t26 = $l3; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
__st64($__astroPHP_M, $t25, $t26);
} while (false);
do {
do {
$t27 = $l0 + 296; if ($t27 < 0 || $t27 + 8 > $__astroPHP_N) __oob($t27);
$t28 = (((((unpack('P', $__astroPHP_M, $t27)[1]) & 0xFFFFFFFF)) & 255) !== 108);
if ($t28) { break 1; }
$t29 = $l0 + 288; if ($t29 < 0 || $t29 + 8 > $__astroPHP_N) __oob($t29);
$t30 = $l0 + 548; $t31 = __shru64((unpack('P', $__astroPHP_M, $t29)[1]), 32); if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
C151::f151($l1, $l0);
$t32 = $l1; if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
$l3 = unpack('P', $__astroPHP_M, $t32)[1];
$t33 = $l1 + 8; if ($t33 < 0 || $t33 + 8 > $__astroPHP_N) __oob($t33);
$t34 = $l0 + 296; $t35 = unpack('P', $__astroPHP_M, $t33)[1]; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
__st64($__astroPHP_M, $t34, $t35);
$t36 = $l0 + 288; $t37 = $l3; if ($t36 < 0 || $t36 + 8 > $__astroPHP_N) __oob($t36);
__st64($__astroPHP_M, $t36, $t37);
break 2;
} while (false);
$l2 = 0;
$t38 = $l0 + 296; if ($t38 < 0 || $t38 + 1 > $__astroPHP_N) __oob($t38);
$t39 = (((((ord($__astroPHP_M[$t38])) + 4294967292) & 0xFFFFFFFF) & 255) < 88);
if ($t39) { break 4; }
} while (false);
do {
$t40 = $l0 + 296; if ($t40 < 0 || $t40 + 8 > $__astroPHP_N) __oob($t40);
$t41 = (((((((unpack('P', $__astroPHP_M, $t40)[1]) & 0xFFFFFFFF)) + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t41) { break 1; }
$t42 = $l0 + 298; if ($t42 < 0 || $t42 + 1 > $__astroPHP_N) __oob($t42);
$t43 = (((ord($__astroPHP_M[$t42])) & 1) === 0);
if ($t43) { break 1; }
$t44 = $l0 + 288; if ($t44 < 0 || $t44 + 8 > $__astroPHP_N) __oob($t44);
$l3 = unpack('P', $__astroPHP_M, $t44)[1];
C150::f150($l0, ($l3 & 0xFFFFFFFF), ((__shru64($l3, 32)) & 0xFFFFFFFF));
} while (false);
$t45 = $l0 + 292; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$t46 = $l0 + 548; $t47 = unpack('V', $__astroPHP_M, $t45)[1]; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255); $__astroPHP_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroPHP_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroPHP_M[$t46 + 3] = chr(($t47 >> 24) & 255);
C151::f151($l1, $l0);
$t48 = $l1; if ($t48 < 0 || $t48 + 8 > $__astroPHP_N) __oob($t48);
$l3 = unpack('P', $__astroPHP_M, $t48)[1];
$t49 = $l1 + 8; if ($t49 < 0 || $t49 + 8 > $__astroPHP_N) __oob($t49);
$l4 = unpack('P', $__astroPHP_M, $t49)[1];
$l2 = 25;
break 2;
} while (false);
do {
$t50 = (((($l2 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t50) { break 1; }
$t51 = $l0 + 298; if ($t51 < 0 || $t51 + 1 > $__astroPHP_N) __oob($t51);
$t52 = (((ord($__astroPHP_M[$t51])) & 1) === 0);
if ($t52) { break 1; }
C150::f150($l0, ($l3 & 0xFFFFFFFF), ((__shru64($l3, 32)) & 0xFFFFFFFF));
} while (false);
$t53 = $l0 + 292; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$t54 = $l0 + 548; $t55 = unpack('V', $__astroPHP_M, $t53)[1]; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255); $__astroPHP_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroPHP_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroPHP_M[$t54 + 3] = chr(($t55 >> 24) & 255);
C151::f151($l1, $l0);
$t56 = $l1; if ($t56 < 0 || $t56 + 8 > $__astroPHP_N) __oob($t56);
$l3 = unpack('P', $__astroPHP_M, $t56)[1];
$t57 = $l1 + 8; if ($t57 < 0 || $t57 + 8 > $__astroPHP_N) __oob($t57);
$l4 = unpack('P', $__astroPHP_M, $t57)[1];
$l2 = 65;
} while (false);
$t58 = $l0 + 288; $t59 = $l3; if ($t58 < 0 || $t58 + 8 > $__astroPHP_N) __oob($t58);
__st64($__astroPHP_M, $t58, $t59);
$l3 = $l4;
$t60 = $l0 + 296; $t61 = $l3; if ($t60 < 0 || $t60 + 8 > $__astroPHP_N) __oob($t60);
__st64($__astroPHP_M, $t60, $t61);
$l2 = (int)(($l2 === ((($l3 & 0xFFFFFFFF)) & 255)));
} while (false);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
