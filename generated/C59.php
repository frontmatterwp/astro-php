<?php
namespace AstroPHP\Internal\Generated;
final class C59 {
public static function f59($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
do {
$t0 = $l1;
if ($t0) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$l4 = ($l0 + (__mul32($l1, 20))) & 0xFFFFFFFF;
$t1 = $l0 + 16; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l5 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l0 + 12; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l6 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l0 + 8; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l7 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l0; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
$l16 = unpack('P', $__astroPHP_M, $t4)[1];
do {
do {
$t5 = ($l1 !== 1);
if ($t5) { break 1; }
$l1 = $l0;
$l8 = 0;
$l9 = ($l0 + 20) & 0xFFFFFFFF;
break 2;
} while (false);
$t6 = $l2 + 12; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l10 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l2 + 8; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l11 = unpack('V', $__astroPHP_M, $t7)[1];
$l12 = $l0;
$l8 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l13 = $l8;
$l8 = ($l0 + (__mul32($l13, 20))) & 0xFFFFFFFF;
$t8 = $l8 + 16; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l9 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l8 + 8; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$l17 = unpack('P', $__astroPHP_M, $t9)[1];
$l1 = $l12;
$t10 = $l8; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
$t11 = $l1; $t12 = unpack('P', $__astroPHP_M, $t10)[1]; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
__st64($__astroPHP_M, $t11, $t12);
$t13 = $l1 + 8; $t14 = $l17; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
__st64($__astroPHP_M, $t13, $t14);
$t15 = $l1 + 16; $t16 = $l9; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = (($l1 + 32) & 0xFFFFFFFF); if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l14 = unpack('V', $__astroPHP_M, $t17)[1];
$l15 = ($l1 + 28) & 0xFFFFFFFF;
$t18 = $l15; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l9 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = (($l1 + 36) & 0xFFFFFFFF); if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = $l8 + 16; $t21 = unpack('V', $__astroPHP_M, $t19)[1]; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l15; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
$t23 = $l8 + 8; $t24 = unpack('P', $__astroPHP_M, $t22)[1]; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
__st64($__astroPHP_M, $t23, $t24);
$l15 = ($l1 + 20) & 0xFFFFFFFF;
$t25 = $l15; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
$t26 = $l8; $t27 = unpack('P', $__astroPHP_M, $t25)[1]; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
__st64($__astroPHP_M, $t26, $t27);
$l12 = $l15;
$l9 = ($l13 + ((($l11 === $l9)) ? ((int)(($l10 >= $l14))) : ((int)(($l11 >= $l9))))) & 0xFFFFFFFF;
$l8 = $l9;
$t28 = ((($l1 + 40) & 0xFFFFFFFF) < $l4);
if ($t28) { continue 1; }
break;
}
$l1 = $l15;
$l8 = $l9;
$l9 = ($l15 + 20) & 0xFFFFFFFF;
} while (false);
$l8 = $l8;
$l1 = $l1;
do {
do {
$l9 = $l9;
$t29 = ($l9 !== $l4);
if ($t29) { break 1; }
$l9 = $l1;
$l1 = $l8;
break 2;
} while (false);
$t30 = $l2 + 12; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l10 = unpack('V', $__astroPHP_M, $t30)[1];
$t31 = $l2 + 8; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l11 = unpack('V', $__astroPHP_M, $t31)[1];
$l8 = $l8;
$l9 = $l9;
$l15 = $l1;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = $l9;
$t32 = (($l1 + 12) & 0xFFFFFFFF); if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l12 = unpack('V', $__astroPHP_M, $t32)[1];
$l13 = ($l1 + 8) & 0xFFFFFFFF;
$t33 = $l13; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$l9 = unpack('V', $__astroPHP_M, $t33)[1];
$l14 = $l8;
$l8 = ($l0 + (__mul32($l14, 20))) & 0xFFFFFFFF;
$t34 = $l8; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
$l17 = unpack('P', $__astroPHP_M, $t34)[1];
$t35 = $l8 + 8; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
$l18 = unpack('P', $__astroPHP_M, $t35)[1];
$l15 = $l15;
$t36 = $l8 + 16; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$t37 = $l15 + 16; $t38 = unpack('V', $__astroPHP_M, $t36)[1]; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l15 + 8; $t40 = $l18; if ($t39 < 0 || $t39 + 8 > $__astroPHP_N) __oob($t39);
__st64($__astroPHP_M, $t39, $t40);
$t41 = $l15; $t42 = $l17; if ($t41 < 0 || $t41 + 8 > $__astroPHP_N) __oob($t41);
__st64($__astroPHP_M, $t41, $t42);
$t43 = $l1 + 16; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$t44 = $l8 + 16; $t45 = unpack('V', $__astroPHP_M, $t43)[1]; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroPHP_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroPHP_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l13; if ($t46 < 0 || $t46 + 8 > $__astroPHP_N) __oob($t46);
$t47 = $l8 + 8; $t48 = unpack('P', $__astroPHP_M, $t46)[1]; if ($t47 < 0 || $t47 + 8 > $__astroPHP_N) __oob($t47);
__st64($__astroPHP_M, $t47, $t48);
$t49 = $l1; if ($t49 < 0 || $t49 + 8 > $__astroPHP_N) __oob($t49);
$t50 = $l8; $t51 = unpack('P', $__astroPHP_M, $t49)[1]; if ($t50 < 0 || $t50 + 8 > $__astroPHP_N) __oob($t50);
__st64($__astroPHP_M, $t50, $t51);
$l13 = ($l14 + ((($l11 === $l9)) ? ((int)(($l10 >= $l12))) : ((int)(($l11 >= $l9))))) & 0xFFFFFFFF;
$l8 = $l13;
$l12 = ($l1 + 20) & 0xFFFFFFFF;
$l9 = $l12;
$l15 = $l1;
$t52 = ($l12 !== $l4);
if ($t52) { continue 1; }
break;
}
$l9 = ($l12 + 4294967276) & 0xFFFFFFFF;
$l1 = $l13;
} while (false);
$l15 = $l1;
$l1 = ($l0 + (__mul32($l15, 20))) & 0xFFFFFFFF;
$t53 = $l1; if ($t53 < 0 || $t53 + 8 > $__astroPHP_N) __oob($t53);
$l17 = unpack('P', $__astroPHP_M, $t53)[1];
$t54 = $l1 + 8; if ($t54 < 0 || $t54 + 8 > $__astroPHP_N) __oob($t54);
$l18 = unpack('P', $__astroPHP_M, $t54)[1];
$t55 = $l2 + 12; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$l0 = unpack('V', $__astroPHP_M, $t55)[1];
$t56 = $l2 + 8; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$l8 = unpack('V', $__astroPHP_M, $t56)[1];
$l9 = $l9;
$t57 = $l1 + 16; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$t58 = $l9 + 16; $t59 = unpack('V', $__astroPHP_M, $t57)[1]; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255); $__astroPHP_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroPHP_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroPHP_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l9 + 8; $t61 = $l18; if ($t60 < 0 || $t60 + 8 > $__astroPHP_N) __oob($t60);
__st64($__astroPHP_M, $t60, $t61);
$t62 = $l9; $t63 = $l17; if ($t62 < 0 || $t62 + 8 > $__astroPHP_N) __oob($t62);
__st64($__astroPHP_M, $t62, $t63);
$t64 = $l1 + 16; $t65 = $l5; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$__astroPHP_M[$t64] = chr($t65 & 255); $__astroPHP_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroPHP_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroPHP_M[$t64 + 3] = chr(($t65 >> 24) & 255);
$t66 = $l1 + 12; $t67 = $l6; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$__astroPHP_M[$t66] = chr($t67 & 255); $__astroPHP_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroPHP_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroPHP_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l1 + 8; $t69 = $l7; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$__astroPHP_M[$t68] = chr($t69 & 255); $__astroPHP_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroPHP_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroPHP_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l1; $t71 = $l16; if ($t70 < 0 || $t70 + 8 > $__astroPHP_N) __oob($t70);
__st64($__astroPHP_M, $t70, $t71);
return ($l15 + ((($l8 === $l7)) ? ((int)(($l0 >= $l6))) : ((int)(($l8 >= $l7))))) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
