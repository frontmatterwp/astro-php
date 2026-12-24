<?php
namespace AstroPHP\Internal\Generated;
final class C241 {
public static function f241($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
$t0 = $l0 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l5 = unpack('P', $__astroPHP_M, $t0)[1];
do {
do {
do {
do {
do {
do {
do {
$t1 = $l0 + 296; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
$l2 = ((unpack('P', $__astroPHP_M, $t1)[1]) & 0xFFFFFFFF);
$l3 = $l2 & 255;
$t2 = ($l3 + 4294967255) & 0xFFFFFFFF;
if ($t2 === 0) { break 4; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 2; } elseif ($t2 === 3) { break 4; } else { break 1; }
} while (false);
$t3 = ($l3 === 10);
if ($t3) { break 2; }
$t4 = ($l3 === 87);
if ($t4) { break 4; }
} while (false);
$t5 = C243::f243($l0);
$l2 = $t5;
break 4;
} while (false);
do {
$t6 = (((($l2 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t6) { break 1; }
$t7 = $l0 + 298; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$t8 = (((ord($__astroPHP_M[$t7])) & 1) === 0);
if ($t8) { break 1; }
C150::f150($l0, ($l5 & 0xFFFFFFFF), ((__shru64($l5, 32)) & 0xFFFFFFFF));
} while (false);
$t9 = $l0 + 292; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = $l0 + 548; $t11 = unpack('V', $__astroPHP_M, $t9)[1]; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
C151::f151($l1, $l0);
$t12 = $l1; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
$l5 = unpack('P', $__astroPHP_M, $t12)[1];
$t13 = $l1 + 8; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
$l6 = unpack('P', $__astroPHP_M, $t13)[1];
$t14 = $l0 + 296; $t15 = $l6; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
__st64($__astroPHP_M, $t14, $t15);
$t16 = $l0 + 288; $t17 = $l5; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
__st64($__astroPHP_M, $t16, $t17);
$l2 = (int)((((($l6 & 0xFFFFFFFF)) & 255) === 17));
break 3;
} while (false);
do {
$t18 = (((($l2 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t18) { break 1; }
$t19 = $l0 + 298; if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$t20 = (((ord($__astroPHP_M[$t19])) & 1) === 0);
if ($t20) { break 1; }
C150::f150($l0, ($l5 & 0xFFFFFFFF), ((__shru64($l5, 32)) & 0xFFFFFFFF));
} while (false);
$t21 = $l0 + 292; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = $l0 + 548; $t23 = unpack('V', $__astroPHP_M, $t21)[1]; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
C151::f151($l1, $l0);
$t24 = $l1; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
$l5 = unpack('P', $__astroPHP_M, $t24)[1];
$t25 = $l1 + 8; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
$l6 = unpack('P', $__astroPHP_M, $t25)[1];
$t26 = $l0 + 296; $t27 = $l6; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
__st64($__astroPHP_M, $t26, $t27);
$t28 = $l0 + 288; $t29 = $l5; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
__st64($__astroPHP_M, $t28, $t29);
$l2 = ($l6 & 0xFFFFFFFF);
$l3 = $l2 & 255;
$t30 = ($l3 === 108);
if ($t30) { break 3; }
$t31 = ($l3 === 166);
if ($t31) { break 3; }
$l2 = ((int)((((($l2 + 107) & 0xFFFFFFFF) & 255) < 12))) | ((int)((((($l2 + 4294967292) & 0xFFFFFFFF) & 255) < 88)));
break 2;
} while (false);
do {
$t32 = (((($l2 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t32) { break 1; }
$t33 = $l0 + 298; if ($t33 < 0 || $t33 + 1 > $__astroPHP_N) __oob($t33);
$t34 = (((ord($__astroPHP_M[$t33])) & 1) === 0);
if ($t34) { break 1; }
C150::f150($l0, ($l5 & 0xFFFFFFFF), ((__shru64($l5, 32)) & 0xFFFFFFFF));
} while (false);
$t35 = $l0 + 292; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$t36 = $l0 + 548; $t37 = unpack('V', $__astroPHP_M, $t35)[1]; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
C151::f151($l1, $l0);
$t38 = $l1; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
$l5 = unpack('P', $__astroPHP_M, $t38)[1];
$t39 = $l1 + 8; if ($t39 < 0 || $t39 + 8 > $__astroPHP_N) __oob($t39);
$l6 = unpack('P', $__astroPHP_M, $t39)[1];
$t40 = $l0 + 296; $t41 = $l6; if ($t40 < 0 || $t40 + 8 > $__astroPHP_N) __oob($t40);
__st64($__astroPHP_M, $t40, $t41);
$t42 = $l0 + 288; $t43 = $l5; if ($t42 < 0 || $t42 + 8 > $__astroPHP_N) __oob($t42);
__st64($__astroPHP_M, $t42, $t43);
do {
$l4 = ($l6 & 0xFFFFFFFF);
$l2 = $l4 & 255;
$l3 = ($l2 + 4294967194) & 0xFFFFFFFF;
$t44 = ($l3 > 7);
if ($t44) { break 1; }
$t45 = ((1 << ($l3 & 31)) & 0xFFFFFFFF) & 193;
if ($t45) { break 3; }
} while (false);
$t46 = ($l2 === 143);
if ($t46) { break 2; }
$t47 = ($l2 === 166);
if ($t47) { break 2; }
$l2 = ((int)((($l4 & 255) === 166))) | (((int)((((($l4 + 107) & 0xFFFFFFFF) & 255) < 12))) | ((int)((((($l4 + 4294967292) & 0xFFFFFFFF) & 255) < 88))));
} while (false);
$t48 = $l2;
if ($t48) { break 1; }
C138::f138($l0);
} while (false);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
