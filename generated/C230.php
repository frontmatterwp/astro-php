<?php
namespace AstroPHP\Internal\Generated;
final class C230 {
public static function f230($l0) {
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
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l2 = ((unpack('P', $__astroPHP_M, $t0)[1]) & 0xFFFFFFFF);
$l3 = ($l2 + 4294967291) & 0xFFFFFFFF;
$t1 = $l0 + 288; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
$l4 = unpack('P', $__astroPHP_M, $t1)[1];
do {
do {
do {
do {
do {
do {
do {
do {
do {
$l2 = $l2 & 255;
$t2 = ($l2 + 4294967286) & 0xFFFFFFFF;
if ($t2 === 0) { break 3; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 2; } elseif ($t2 === 3) { break 2; } elseif ($t2 === 4) { break 2; } elseif ($t2 === 5) { break 2; } elseif ($t2 === 6) { break 2; } elseif ($t2 === 7) { break 2; } elseif ($t2 === 8) { break 2; } elseif ($t2 === 9) { break 2; } elseif ($t2 === 10) { break 2; } elseif ($t2 === 11) { break 2; } elseif ($t2 === 12) { break 2; } elseif ($t2 === 13) { break 2; } elseif ($t2 === 14) { break 2; } elseif ($t2 === 15) { break 2; } elseif ($t2 === 16) { break 2; } elseif ($t2 === 17) { break 2; } elseif ($t2 === 18) { break 2; } elseif ($t2 === 19) { break 2; } elseif ($t2 === 20) { break 2; } elseif ($t2 === 21) { break 2; } elseif ($t2 === 22) { break 2; } elseif ($t2 === 23) { break 2; } elseif ($t2 === 24) { break 2; } elseif ($t2 === 25) { break 2; } elseif ($t2 === 26) { break 2; } elseif ($t2 === 27) { break 2; } elseif ($t2 === 28) { break 2; } elseif ($t2 === 29) { break 2; } elseif ($t2 === 30) { break 2; } elseif ($t2 === 31) { break 4; } elseif ($t2 === 32) { break 2; } elseif ($t2 === 33) { break 2; } elseif ($t2 === 34) { break 4; } elseif ($t2 === 35) { break 2; } elseif ($t2 === 36) { break 4; } else { break 1; }
} while (false);
$t3 = ($l2 === 87);
if ($t3) { break 3; }
} while (false);
do {
$t4 = (($l3 & 255) > 86);
if ($t4) { break 1; }
$t5 = $l0 + 298; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$t6 = (((ord($__astroPHP_M[$t5])) & 1) === 0);
if ($t6) { break 1; }
C150::f150($l0, ($l4 & 0xFFFFFFFF), ((__shru64($l4, 32)) & 0xFFFFFFFF));
} while (false);
$t7 = $l0 + 292; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = $l0 + 548; $t9 = unpack('V', $__astroPHP_M, $t7)[1]; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
C151::f151($l1, $l0);
$t10 = $l1; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
$l5 = unpack('P', $__astroPHP_M, $t10)[1];
$t11 = $l1 + 8; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
$l4 = unpack('P', $__astroPHP_M, $t11)[1];
$t12 = $l0 + 296; $t13 = $l4; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
$t14 = $l0 + 288; $t15 = $l5; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
__st64($__astroPHP_M, $t14, $t15);
$l3 = ($l4 & 0xFFFFFFFF);
$l0 = $l3 & 255;
$l2 = ($l0 + 4294967194) & 0xFFFFFFFF;
$t16 = ($l2 <= 7);
if ($t16) { break 3; }
break 5;
} while (false);
do {
$t17 = (($l3 & 255) > 86);
if ($t17) { break 1; }
$t18 = $l0 + 298; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$t19 = (((ord($__astroPHP_M[$t18])) & 1) === 0);
if ($t19) { break 1; }
C150::f150($l0, ($l4 & 0xFFFFFFFF), ((__shru64($l4, 32)) & 0xFFFFFFFF));
} while (false);
$t20 = $l0 + 292; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = $l0 + 548; $t22 = unpack('V', $__astroPHP_M, $t20)[1]; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
C151::f151($l1, $l0);
$t23 = $l1; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
$l4 = unpack('P', $__astroPHP_M, $t23)[1];
$t24 = $l1 + 8; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
$l5 = unpack('P', $__astroPHP_M, $t24)[1];
$t25 = $l0 + 296; $t26 = $l5; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
__st64($__astroPHP_M, $t25, $t26);
$t27 = $l0 + 288; $t28 = $l4; if ($t27 < 0 || $t27 + 8 > $__astroPHP_N) __oob($t27);
__st64($__astroPHP_M, $t27, $t28);
$l0 = (int)((((($l5 & 0xFFFFFFFF)) & 255) === 17));
break 6;
} while (false);
do {
$t29 = (($l3 & 255) > 86);
if ($t29) { break 1; }
$t30 = $l0 + 298; if ($t30 < 0 || $t30 + 1 > $__astroPHP_N) __oob($t30);
$t31 = (((ord($__astroPHP_M[$t30])) & 1) === 0);
if ($t31) { break 1; }
C150::f150($l0, ($l4 & 0xFFFFFFFF), ((__shru64($l4, 32)) & 0xFFFFFFFF));
} while (false);
$t32 = $l0 + 292; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$t33 = $l0 + 548; $t34 = unpack('V', $__astroPHP_M, $t32)[1]; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
C151::f151($l1, $l0);
$t35 = $l1; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
$l4 = unpack('P', $__astroPHP_M, $t35)[1];
$t36 = $l1 + 8; if ($t36 < 0 || $t36 + 8 > $__astroPHP_N) __oob($t36);
$l5 = unpack('P', $__astroPHP_M, $t36)[1];
$t37 = $l0 + 296; $t38 = $l5; if ($t37 < 0 || $t37 + 8 > $__astroPHP_N) __oob($t37);
__st64($__astroPHP_M, $t37, $t38);
$t39 = $l0 + 288; $t40 = $l4; if ($t39 < 0 || $t39 + 8 > $__astroPHP_N) __oob($t39);
__st64($__astroPHP_M, $t39, $t40);
$l3 = ($l5 & 0xFFFFFFFF);
$l2 = $l3 & 255;
$l0 = ($l2 + 4294967194) & 0xFFFFFFFF;
$t41 = ($l0 > 7);
if ($t41) { break 2; }
$t42 = ((((1 << ($l0 & 31)) & 0xFFFFFFFF) & 193) === 0);
if ($t42) { break 2; }
$l0 = 1;
break 5;
} while (false);
$t43 = ((((1 << ($l2 & 31)) & 0xFFFFFFFF) & 193) === 0);
if ($t43) { break 2; }
break 3;
} while (false);
do {
$t44 = ($l2 !== 143);
if ($t44) { break 1; }
$l0 = 1;
break 4;
} while (false);
$l0 = 1;
$t45 = ($l2 === 166);
if ($t45) { break 3; }
$l0 = ((int)((($l3 & 255) === 166))) | (((int)((((($l3 + 107) & 0xFFFFFFFF) & 255) < 12))) | ((int)((((($l3 + 4294967292) & 0xFFFFFFFF) & 255) < 88))));
break 3;
} while (false);
$t46 = ($l0 === 143);
if ($t46) { break 1; }
$t47 = ($l0 === 166);
if ($t47) { break 1; }
$t48 = (($l3 & 255) === 166);
if ($t48) { break 1; }
$t49 = (((($l3 + 107) & 0xFFFFFFFF) & 255) < 12);
if ($t49) { break 1; }
$l0 = 0;
$t50 = (((($l3 + 4294967292) & 0xFFFFFFFF) & 255) >= 88);
if ($t50) { break 2; }
} while (false);
$l0 = (int)((($l4 & 256) === 0));
} while (false);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
