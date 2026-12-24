<?php
namespace AstroPHP\Internal\Generated;
final class C226 {
public static function f226($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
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
$l4 = unpack('P', $__astroPHP_M, $t4)[1];
C150::f150($l0, ($l4 & 0xFFFFFFFF), ((__shru64($l4, 32)) & 0xFFFFFFFF));
} while (false);
$t5 = $l0 + 292; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l0 + 548; $t7 = unpack('V', $__astroPHP_M, $t5)[1]; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
C151::f151($l1, $l0);
$t8 = $l1; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$l4 = unpack('P', $__astroPHP_M, $t8)[1];
$t9 = $l1 + 8; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$l5 = unpack('P', $__astroPHP_M, $t9)[1];
$t10 = $l0 + 296; $t11 = $l5; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$t12 = $l0 + 288; $t13 = $l4; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
$l2 = 1;
do {
do {
$l3 = ($l5 & 0xFFFFFFFF);
$t14 = (($l3 & 255) + 4294967194) & 0xFFFFFFFF;
if ($t14 === 0) { break 2; } elseif ($t14 === 1) { break 1; } elseif ($t14 === 2) { break 1; } elseif ($t14 === 3) { break 1; } elseif ($t14 === 4) { break 1; } elseif ($t14 === 5) { break 1; } elseif ($t14 === 6) { break 2; } else { break 1; }
} while (false);
do {
do {
do {
$t15 = C617::f617($l3);
$t16 = $t15;
if ($t16) { break 1; }
do {
$t17 = (((($l3 + 4294967292) & 0xFFFFFFFF) & 255) <= 87);
if ($t17) { break 1; }
$l2 = 0;
break 5;
} while (false);
$l2 = 0;
$t18 = C212::f212($l3);
$t19 = ($t18 === 0);
if ($t19) { break 2; }
break 4;
} while (false);
do {
$t20 = (((($l3 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t20) { break 1; }
$t21 = $l0 + 298; if ($t21 < 0 || $t21 + 1 > $__astroPHP_N) __oob($t21);
$t22 = (((ord($__astroPHP_M[$t21])) & 1) === 0);
if ($t22) { break 1; }
C150::f150($l0, ($l4 & 0xFFFFFFFF), ((__shru64($l4, 32)) & 0xFFFFFFFF));
} while (false);
$t23 = $l0 + 292; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$t24 = $l0 + 548; $t25 = unpack('V', $__astroPHP_M, $t23)[1]; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
C151::f151($l1, $l0);
$t26 = $l1; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
$l4 = unpack('P', $__astroPHP_M, $t26)[1];
$t27 = $l1 + 8; if ($t27 < 0 || $t27 + 8 > $__astroPHP_N) __oob($t27);
$l5 = unpack('P', $__astroPHP_M, $t27)[1];
$t28 = $l0 + 296; $t29 = $l5; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
__st64($__astroPHP_M, $t28, $t29);
$t30 = $l0 + 288; $t31 = $l4; if ($t30 < 0 || $t30 + 8 > $__astroPHP_N) __oob($t30);
__st64($__astroPHP_M, $t30, $t31);
$l2 = ($l5 & 0xFFFFFFFF);
$t32 = (((($l2 + 4294967292) & 0xFFFFFFFF) & 255) > 87);
if ($t32) { break 2; }
$t33 = C212::f212($l2);
$t34 = $t33;
if ($t34) { break 2; }
$l2 = 1;
break 3;
} while (false);
do {
$t35 = (((($l3 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t35) { break 1; }
$t36 = $l0 + 298; if ($t36 < 0 || $t36 + 1 > $__astroPHP_N) __oob($t36);
$t37 = (((ord($__astroPHP_M[$t36])) & 1) === 0);
if ($t37) { break 1; }
C150::f150($l0, ($l4 & 0xFFFFFFFF), ((__shru64($l4, 32)) & 0xFFFFFFFF));
} while (false);
$t38 = $l0 + 292; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$t39 = $l0 + 548; $t40 = unpack('V', $__astroPHP_M, $t38)[1]; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
C151::f151($l1, $l0);
$t41 = $l1; if ($t41 < 0 || $t41 + 8 > $__astroPHP_N) __oob($t41);
$l4 = unpack('P', $__astroPHP_M, $t41)[1];
$t42 = $l1 + 8; if ($t42 < 0 || $t42 + 8 > $__astroPHP_N) __oob($t42);
$t43 = $l0 + 296; $t44 = unpack('P', $__astroPHP_M, $t42)[1]; if ($t43 < 0 || $t43 + 8 > $__astroPHP_N) __oob($t43);
__st64($__astroPHP_M, $t43, $t44);
$t45 = $l0 + 288; $t46 = $l4; if ($t45 < 0 || $t45 + 8 > $__astroPHP_N) __oob($t45);
__st64($__astroPHP_M, $t45, $t46);
} while (false);
do {
$t47 = $l0 + 296; if ($t47 < 0 || $t47 + 1 > $__astroPHP_N) __oob($t47);
$l2 = ord($__astroPHP_M[$t47]);
$t48 = (((($l2 + 4294967197) & 0xFFFFFFFF) & 255) >= 2);
if ($t48) { break 1; }
$l2 = 1;
break 2;
} while (false);
do {
$t49 = (($l2 & 255) === 126);
if ($t49) { break 1; }
$l2 = 0;
break 2;
} while (false);
$t50 = $l0 + 292; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$t51 = $l0 + 548; $t52 = unpack('V', $__astroPHP_M, $t50)[1]; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$__astroPHP_M[$t51] = chr($t52 & 255); $__astroPHP_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroPHP_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroPHP_M[$t51 + 3] = chr(($t52 >> 24) & 255);
C151::f151($l1, $l0);
$t53 = $l1; if ($t53 < 0 || $t53 + 8 > $__astroPHP_N) __oob($t53);
$l4 = unpack('P', $__astroPHP_M, $t53)[1];
$t54 = $l1 + 8; if ($t54 < 0 || $t54 + 8 > $__astroPHP_N) __oob($t54);
$l5 = unpack('P', $__astroPHP_M, $t54)[1];
$t55 = $l0 + 296; $t56 = $l5; if ($t55 < 0 || $t55 + 8 > $__astroPHP_N) __oob($t55);
__st64($__astroPHP_M, $t55, $t56);
$t57 = $l0 + 288; $t58 = $l4; if ($t57 < 0 || $t57 + 8 > $__astroPHP_N) __oob($t57);
__st64($__astroPHP_M, $t57, $t58);
do {
$l0 = (($l5 & 0xFFFFFFFF)) & 255;
$t59 = ((($l0 + 4294967197) & 0xFFFFFFFF) < 2);
if ($t59) { break 1; }
$l2 = 0;
$t60 = ($l0 !== 131);
if ($t60) { break 2; }
} while (false);
$l2 = 1;
} while (false);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
