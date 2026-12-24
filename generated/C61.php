<?php
namespace AstroPHP\Internal\Generated;
final class C61 {
public static function f61($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ord($__astroPHP_M[$t0]);
if ($t1 === 0) { break 6; } elseif ($t1 === 1) { break 1; } elseif ($t1 === 2) { break 2; } elseif ($t1 === 3) { break 3; } elseif ($t1 === 4) { break 4; } elseif ($t1 === 5) { break 5; } else { break 6; }
} while (false);
$t2 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = $l0 + 1; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$l0 = ord($__astroPHP_M[$t3]);
C111::f111(unpack('V', $__astroPHP_M, $t2)[1], ($l0) ? 1060035 : 1060030, ($l0) ? 4 : 5);
$l0 = 0;
break 7;
} while (false);
$t4 = C62::f62(($l0 + 8) & 0xFFFFFFFF, $l1);
$l0 = $t4;
break 6;
} while (false);
$t5 = $l0 + 12; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l3 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l0 + 8; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l0 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l1; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l4 = unpack('V', $__astroPHP_M, $t7)[1];
C111::f111($l4, 1060026, 1);
$t8 = $l2 + 56; $t9 = 255; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255);
C5::f5(($l2 + 56) & 0xFFFFFFFF, $l1, $l2, $l0, $l3);
do {
$t10 = $l2 + 56; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$t11 = ((ord($__astroPHP_M[$t10])) !== 255);
if ($t11) { break 1; }
C111::f111($l4, 1060026, 1);
$t12 = $l2 + 56; $t13 = 255; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255);
} while (false);
$l0 = 0;
do {
$t14 = $l2 + 56; if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$t15 = ((ord($__astroPHP_M[$t14])) === 255);
if ($t15) { break 1; }
$t16 = $l2 + 56; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
$t17 = $l2 + 16; $t18 = unpack('P', $__astroPHP_M, $t16)[1]; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
__st64($__astroPHP_M, $t17, $t18);
$t19 = C108::f108(($l2 + 16) & 0xFFFFFFFF);
$l0 = $t19;
} while (false);
$l0 = $l0;
break 5;
} while (false);
$t20 = C63::f63($l1, ($l0 + 4) & 0xFFFFFFFF);
$l0 = $t20;
break 4;
} while (false);
$t21 = $l0 + 12; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l3 = unpack('V', $__astroPHP_M, $t21)[1];
$t22 = $l1; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l5 = unpack('V', $__astroPHP_M, $t22)[1];
C111::f111($l5, 1060040, 1);
$l4 = 1;
do {
$t23 = $l3;
if ($t23) { break 1; }
C111::f111($l5, 1060029, 1);
$l4 = 0;
} while (false);
$t24 = $l2 + 60; $t25 = $l4; if ($t24 < 0 || $t24 + 1 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255);
$t26 = $l2 + 56; $t27 = $l1; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l0 + 8; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l1 = unpack('V', $__astroPHP_M, $t28)[1];
$t29 = $l0 + 4; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l0 = unpack('V', $__astroPHP_M, $t29)[1];
$t30 = $l2 + 48; $t31 = ($l0) ? $l3 : 0; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$l1 = $l1;
$t32 = $l2 + 44; $t33 = $l1; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l2 + 40; $t35 = $l0; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l2 + 36; $t37 = 0; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$l3 = (int)(($l0 !== 0));
$t38 = $l2 + 32; $t39 = $l3; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l2 + 28; $t41 = $l1; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255); $__astroPHP_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroPHP_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroPHP_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l2 + 24; $t43 = $l0; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255); $__astroPHP_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroPHP_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroPHP_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l2 + 20; $t45 = 0; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroPHP_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroPHP_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l2 + 16; $t47 = $l3; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255); $__astroPHP_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroPHP_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroPHP_M[$t46 + 3] = chr(($t47 >> 24) & 255);
while (true) {
\AstroPHP\Internal\Budget::tick();
C93::f93(($l2 + 8) & 0xFFFFFFFF, ($l2 + 16) & 0xFFFFFFFF);
$t48 = $l2 + 8; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$l0 = unpack('V', $__astroPHP_M, $t48)[1];
$t49 = ($l0 === 0);
if ($t49) { break 3; }
$t50 = $l2 + 12; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$t51 = C64::f64(($l2 + 56) & 0xFFFFFFFF, $l0, unpack('V', $__astroPHP_M, $t50)[1]);
$l0 = $t51;
$t52 = ($l0 === 0);
if ($t52) { continue 1; }
break;
}
$l0 = $l0;
break 3;
} while (false);
$t53 = $l1; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
C111::f111(unpack('V', $__astroPHP_M, $t53)[1], 1048623, 4);
$l0 = 0;
break 2;
} while (false);
do {
$t54 = $l2 + 60; if ($t54 < 0 || $t54 + 1 > $__astroPHP_N) __oob($t54);
$t55 = ((ord($__astroPHP_M[$t54])) === 0);
if ($t55) { break 1; }
$t56 = $l2 + 56; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$t57 = (unpack('V', $__astroPHP_M, $t56)[1]); if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
C111::f111(unpack('V', $__astroPHP_M, $t57)[1], 1060029, 1);
} while (false);
$l0 = 0;
} while (false);
$__astroPHP_G0 = ($l2 + 64) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
