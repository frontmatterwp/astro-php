<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4524 {
public static function f4524($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
do {
do {
$t0 = $l0 + 56; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l0 + 52; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = ($l4 === (unpack('V', $__astroCompiler_M, $t1)[1]));
if ($t2) { break 1; }
$t3 = $l4; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = ((ord($__astroCompiler_M[$t3])) === 123);
if ($t4) { break 2; }
} while (false);
C4514::f4514(($l3 + 24) & 0xFFFFFFFF, $l0);
$t5 = $l3 + 28; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l4 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l3 + 24; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l5 = unpack('V', $__astroCompiler_M, $t6)[1];
break 2;
} while (false);
$t7 = C3776::f3776($l0);
C4517::f4517(($l3 + 32) & 0xFFFFFFFF, $l0);
$t8 = $l3 + 36; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l4 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l3 + 32; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l5 = unpack('V', $__astroCompiler_M, $t9)[1];
} while (false);
do {
do {
do {
do {
do {
$t10 = ($l5 + 1) & 0xFFFFFFFF;
if ($t10 === 0) { break 1; } elseif ($t10 === 1) { break 4; } elseif ($t10 === 2) { break 2; } elseif ($t10 === 3) { break 3; } else { break 1; }
} while (false);
$t11 = $l2; $t12 = 0; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255);
break 4;
} while (false);
do {
$t13 = ($l4 < 128);
if ($t13) { break 1; }
$t14 = $l3 + 44; $t15 = 0; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
C3503::f3503(($l3 + 16) & 0xFFFFFFFF, $l4, ($l3 + 44) & 0xFFFFFFFF);
$t16 = $l3 + 16; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l5 = unpack('V', $__astroCompiler_M, $t16)[1];
do {
$t17 = $l1 + 8; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = $l1 + 4; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l4 = unpack('V', $__astroCompiler_M, $t18)[1];
$t19 = $l3 + 20; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l0 = unpack('V', $__astroCompiler_M, $t19)[1];
$t20 = ((((unpack('V', $__astroCompiler_M, $t17)[1]) - $l4) & 0xFFFFFFFF) >= $l0);
if ($t20) { break 1; }
C7213::f7213($l1, $l0);
$t21 = $l1 + 4; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l4 = unpack('V', $__astroCompiler_M, $t21)[1];
} while (false);
do {
$t22 = ($l0 === 0);
if ($t22) { break 1; }
__copy($__astroCompiler_M, $l4, $l5, $l0);
} while (false);
$t23 = $l1 + 4; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$t24 = $l1 + 4; $t25 = ((unpack('V', $__astroCompiler_M, $t23)[1]) + $l0) & 0xFFFFFFFF; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
break 4;
} while (false);
do {
$t26 = $l1 + 4; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l0 = unpack('V', $__astroCompiler_M, $t26)[1];
$t27 = $l1 + 8; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$t28 = ($l0 !== (unpack('V', $__astroCompiler_M, $t27)[1]));
if ($t28) { break 1; }
C7217::f7217($l1);
$t29 = $l1 + 4; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l0 = unpack('V', $__astroCompiler_M, $t29)[1];
} while (false);
$t30 = $l0; $t31 = $l4; if ($t30 < 0 || $t30 + 1 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255);
$t32 = $l1 + 4; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$t33 = $l1 + 4; $t34 = ((unpack('V', $__astroCompiler_M, $t32)[1]) + 1) & 0xFFFFFFFF; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
break 3;
} while (false);
C4522::f4522($l0, $l4, $l1);
break 2;
} while (false);
do {
do {
$t35 = ($l4 === 65533);
if ($t35) { break 1; }
$t36 = ($l4 >= 128);
if ($t36) { break 2; }
do {
$t37 = $l1 + 4; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$l0 = unpack('V', $__astroCompiler_M, $t37)[1];
$t38 = $l1 + 8; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$t39 = ($l0 !== (unpack('V', $__astroCompiler_M, $t38)[1]));
if ($t39) { break 1; }
C7217::f7217($l1);
$t40 = $l1 + 4; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$l0 = unpack('V', $__astroCompiler_M, $t40)[1];
} while (false);
$t41 = $l0; $t42 = $l4; if ($t41 < 0 || $t41 + 1 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255);
$t43 = $l1 + 4; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$t44 = $l1 + 4; $t45 = ((unpack('V', $__astroCompiler_M, $t43)[1]) + 1) & 0xFFFFFFFF; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
break 3;
} while (false);
$t46 = $l0 + 75; if ($t46 < 0 || $t46 + 1 > $__astroCompiler_N) __oob($t46);
$t47 = ((ord($__astroCompiler_M[$t46])) === 0);
if ($t47) { break 1; }
do {
$t48 = $l1 + 8; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$t49 = $l1 + 4; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$l0 = unpack('V', $__astroCompiler_M, $t49)[1];
$t50 = ((((unpack('V', $__astroCompiler_M, $t48)[1]) - $l0) & 0xFFFFFFFF) > 6);
if ($t50) { break 1; }
C7213::f7213($l1, 7);
$t51 = $l1 + 4; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$l0 = unpack('V', $__astroCompiler_M, $t51)[1];
} while (false);
$t52 = 0 + 1116882; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$t53 = $l0 + 3; $t54 = unpack('V', $__astroCompiler_M, $t52)[1]; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$__astroCompiler_M[$t53] = chr($t54 & 255); $__astroCompiler_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroCompiler_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroCompiler_M[$t53 + 3] = chr(($t54 >> 24) & 255);
$t55 = 0 + 1116879; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$t56 = $l0; $t57 = unpack('V', $__astroCompiler_M, $t55)[1]; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255); $__astroCompiler_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroCompiler_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroCompiler_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l1 + 4; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$t59 = $l1 + 4; $t60 = ((unpack('V', $__astroCompiler_M, $t58)[1]) + 7) & 0xFFFFFFFF; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$__astroCompiler_M[$t59] = chr($t60 & 255); $__astroCompiler_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroCompiler_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroCompiler_M[$t59 + 3] = chr(($t60 >> 24) & 255);
break 2;
} while (false);
$t61 = $l3 + 44; $t62 = 0; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$__astroCompiler_M[$t61] = chr($t62 & 255); $__astroCompiler_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroCompiler_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroCompiler_M[$t61 + 3] = chr(($t62 >> 24) & 255);
C3503::f3503(($l3 + 8) & 0xFFFFFFFF, $l4, ($l3 + 44) & 0xFFFFFFFF);
$t63 = $l3 + 8; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$l5 = unpack('V', $__astroCompiler_M, $t63)[1];
do {
$t64 = $l1 + 8; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$t65 = $l1 + 4; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$l4 = unpack('V', $__astroCompiler_M, $t65)[1];
$t66 = $l3 + 12; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$l0 = unpack('V', $__astroCompiler_M, $t66)[1];
$t67 = ((((unpack('V', $__astroCompiler_M, $t64)[1]) - $l4) & 0xFFFFFFFF) >= $l0);
if ($t67) { break 1; }
C7213::f7213($l1, $l0);
$t68 = $l1 + 4; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$l4 = unpack('V', $__astroCompiler_M, $t68)[1];
} while (false);
do {
$t69 = ($l0 === 0);
if ($t69) { break 1; }
__copy($__astroCompiler_M, $l4, $l5, $l0);
} while (false);
$t70 = $l1 + 4; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$t71 = $l1 + 4; $t72 = ((unpack('V', $__astroCompiler_M, $t70)[1]) + $l0) & 0xFFFFFFFF; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$__astroCompiler_M[$t71] = chr($t72 & 255); $__astroCompiler_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroCompiler_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroCompiler_M[$t71 + 3] = chr(($t72 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l3 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
