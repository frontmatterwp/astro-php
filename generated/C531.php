<?php
namespace AstroPHP\Internal\Generated;
final class C531 {
public static function f531($l0, $l1) {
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
$l9 = 0;
$l10 = 0;
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l10 = unpack('P', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
$l3 = ((unpack('P', $__astroPHP_M, $t1)[1]) & 0xFFFFFFFF);
$t2 = $l2 + 15; $t3 = $l3; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255);
$l4 = 6;
do {
do {
do {
do {
do {
do {
do {
do {
do {
$l5 = $l3 & 255;
$t4 = ($l5 + 4294967282) & 0xFFFFFFFF;
if ($t4 === 0) { break 9; } elseif ($t4 === 1) { break 2; } elseif ($t4 === 2) { break 2; } elseif ($t4 === 3) { break 2; } elseif ($t4 === 4) { break 2; } elseif ($t4 === 5) { break 2; } elseif ($t4 === 6) { break 2; } elseif ($t4 === 7) { break 2; } elseif ($t4 === 8) { break 2; } elseif ($t4 === 9) { break 2; } elseif ($t4 === 10) { break 2; } elseif ($t4 === 11) { break 2; } elseif ($t4 === 12) { break 2; } elseif ($t4 === 13) { break 2; } elseif ($t4 === 14) { break 2; } elseif ($t4 === 15) { break 2; } elseif ($t4 === 16) { break 2; } elseif ($t4 === 17) { break 2; } elseif ($t4 === 18) { break 2; } elseif ($t4 === 19) { break 2; } elseif ($t4 === 20) { break 3; } elseif ($t4 === 21) { break 2; } elseif ($t4 === 22) { break 4; } else { break 1; }
} while (false);
do {
$t5 = ($l5 + 4294967200) & 0xFFFFFFFF;
if ($t5 === 0) { break 5; } elseif ($t5 === 1) { break 2; } elseif ($t5 === 2) { break 2; } elseif ($t5 === 3) { break 2; } elseif ($t5 === 4) { break 2; } elseif ($t5 === 5) { break 2; } elseif ($t5 === 6) { break 2; } elseif ($t5 === 7) { break 2; } elseif ($t5 === 8) { break 2; } elseif ($t5 === 9) { break 2; } elseif ($t5 === 10) { break 2; } elseif ($t5 === 11) { break 2; } elseif ($t5 === 12) { break 2; } elseif ($t5 === 13) { break 2; } elseif ($t5 === 14) { break 2; } elseif ($t5 === 15) { break 2; } elseif ($t5 === 16) { break 6; } elseif ($t5 === 17) { break 2; } elseif ($t5 === 18) { break 2; } elseif ($t5 === 19) { break 2; } elseif ($t5 === 20) { break 2; } elseif ($t5 === 21) { break 2; } elseif ($t5 === 22) { break 2; } elseif ($t5 === 23) { break 2; } elseif ($t5 === 24) { break 2; } elseif ($t5 === 25) { break 2; } elseif ($t5 === 26) { break 2; } elseif ($t5 === 27) { break 7; } else { break 1; }
} while (false);
$t6 = ($l5 === 147);
if ($t6) { break 7; }
} while (false);
$t7 = $l2 + 20; $t8 = 24; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l2 + 16; $t10 = ($l2 + 15) & 0xFFFFFFFF; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
C1871::f1871(1049379, ($l2 + 16) & 0xFFFFFFFF, 1094384);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = 4;
break 6;
} while (false);
$l4 = 5;
break 5;
} while (false);
$l4 = 2;
break 4;
} while (false);
$l4 = 1;
break 3;
} while (false);
$l4 = 0;
break 2;
} while (false);
$l4 = 3;
} while (false);
$l5 = $l4;
$l4 = ($l10 & 0xFFFFFFFF);
do {
$t11 = (((($l3 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t11) { break 1; }
$t12 = $l1 + 298; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$t13 = (((ord($__astroPHP_M[$t12])) & 1) === 0);
if ($t13) { break 1; }
C150::f150($l1, $l4, ((__shru64($l10, 32)) & 0xFFFFFFFF));
} while (false);
$t14 = $l1 + 292; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = $l1 + 548; $t16 = unpack('V', $__astroPHP_M, $t14)[1]; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
C151::f151(($l2 + 16) & 0xFFFFFFFF, $l1);
$t17 = $l2 + 16; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
$l10 = unpack('P', $__astroPHP_M, $t17)[1];
$t18 = $l2 + 24; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
$t19 = $l1 + 296; $t20 = unpack('P', $__astroPHP_M, $t18)[1]; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
__st64($__astroPHP_M, $t19, $t20);
$t21 = $l1 + 288; $t22 = $l10; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
__st64($__astroPHP_M, $t21, $t22);
$t23 = $l1 + 206; if ($t23 < 0 || $t23 + 1 > $__astroPHP_N) __oob($t23);
$l3 = ord($__astroPHP_M[$t23]);
C526::f526($l2, $l1, ($l10 & 0xFFFFFFFF));
$t24 = $l2 + 4; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = $l2 + 20; $t26 = unpack('V', $__astroPHP_M, $t24)[1]; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l2; if ($t27 < 0 || $t27 + 1 > $__astroPHP_N) __oob($t27);
$t28 = $l2 + 16; $t29 = ord($__astroPHP_M[$t27]); if ($t28 < 0 || $t28 + 1 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255);
do {
$t30 = ($l3 === 0);
if ($t30) { break 1; }
C533::f533(($l2 + 16) & 0xFFFFFFFF);
} while (false);
$t31 = $l1 + 548; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l6 = unpack('V', $__astroPHP_M, $t31)[1];
do {
do {
$t32 = $l1 + 544; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l7 = unpack('V', $__astroPHP_M, $t32)[1];
$t33 = $l7 + 8; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$l3 = unpack('V', $__astroPHP_M, $t33)[1];
$t34 = $l3 + 16; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l8 = unpack('V', $__astroPHP_M, $t34)[1];
$t35 = ($l8 >= 24);
if ($t35) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l8 = (($l8 + 4294967272) & 0xFFFFFFFF) & 4294967292;
$t36 = $l3; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$t37 = ($l8 < (unpack('V', $__astroPHP_M, $t36)[1]));
if ($t37) { break 1; }
$t38 = $l3 + 16; $t39 = $l8; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$l1 = $l8;
} while (false);
$t40 = $l2 + 20; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l8 = unpack('V', $__astroPHP_M, $t40)[1];
$t41 = $l2 + 16; if ($t41 < 0 || $t41 + 1 > $__astroPHP_N) __oob($t41);
$l9 = ord($__astroPHP_M[$t41]);
$l3 = $l1;
$l1 = $l3;
do {
$t42 = $l3;
if ($t42) { break 1; }
$t43 = C1786::f1786($l7, 4, 24);
$l1 = $t43;
} while (false);
do {
$l1 = $l1;
$t44 = ($l1 === 0);
if ($t44) { break 1; }
$t45 = $l1 + 20; $t46 = $l5; if ($t45 < 0 || $t45 + 1 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255);
$t47 = $l1 + 16; $t48 = 4294967295; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255); $__astroPHP_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroPHP_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroPHP_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l1 + 12; $t50 = $l8; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$__astroPHP_M[$t49] = chr($t50 & 255); $__astroPHP_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroPHP_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroPHP_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = $l1 + 8; $t52 = $l9; if ($t51 < 0 || $t51 + 1 > $__astroPHP_N) __oob($t51);
$__astroPHP_M[$t51] = chr($t52 & 255);
$t53 = $l1 + 4; $t54 = $l6; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$__astroPHP_M[$t53] = chr($t54 & 255); $__astroPHP_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroPHP_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroPHP_M[$t53 + 3] = chr(($t54 >> 24) & 255);
$t55 = $l1; $t56 = $l4; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255); $__astroPHP_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroPHP_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroPHP_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$t57 = $l0 + 4; $t58 = $l1; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$__astroPHP_M[$t57] = chr($t58 & 255); $__astroPHP_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroPHP_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroPHP_M[$t57 + 3] = chr(($t58 >> 24) & 255);
$t59 = $l0; $t60 = 28; if ($t59 < 0 || $t59 + 1 > $__astroPHP_N) __oob($t59);
$__astroPHP_M[$t59] = chr($t60 & 255);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
return;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
