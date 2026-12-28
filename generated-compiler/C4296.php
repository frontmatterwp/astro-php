<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4296 {
public static function f4296($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l4 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
$t0 = $l1 + 544; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l5 = unpack('V', $__astroCompiler_M, $t0)[1];
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t1 = $l2 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = ((unpack('V', $__astroCompiler_M, $t1)[1]) === 0);
if ($t2) { break 1; }
do {
do {
$t3 = $l5 + 8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l6 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l6 + 16; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l7 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = ($l7 < 8);
if ($t5) { break 1; }
$l7 = (($l7 + 4294967288) & 0xFFFFFFFF) & 4294967292;
$t6 = $l6; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = ($l7 < (unpack('V', $__astroCompiler_M, $t6)[1]));
if ($t7) { break 1; }
$t8 = $l6 + 16; $t9 = $l7; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
break 2;
} while (false);
$t10 = C7214::f7214($l5, 4, 8);
$l7 = $t10;
$t11 = ($l7 === 0);
if ($t11) { break 5; }
} while (false);
$t12 = $l4 + 44; $t13 = $l5; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l4 + 36; $t15 = 4294967296; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
__st64($__astroCompiler_M, $t14, $t15);
$t16 = $l4 + 32; $t17 = $l7; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l1 + 544; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = $l2; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l5 = unpack('V', $__astroCompiler_M, $t19)[1];
$t20 = $l2 + 4; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l7 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = C4295::f4295(unpack('V', $__astroCompiler_M, $t18)[1], $l5, $l7, $l2);
C3555::f3555(($l4 + 32) & 0xFFFFFFFF, 1, $t21);
$t22 = C3601::f3601($l1, 100);
$t23 = $t22;
if ($t23) { break 2; }
break 8;
} while (false);
$t24 = $l4 + 44; $t25 = $l5; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l4 + 40; $t27 = 0; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l4 + 32; $t29 = 4; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
__st64($__astroCompiler_M, $t28, $t29);
$t30 = $l1 + 296; if ($t30 < 0 || $t30 + 1 > $__astroCompiler_N) __oob($t30);
$l2 = ord($__astroCompiler_M[$t30]);
$t31 = ($l2 === 109);
if ($t31) { break 2; }
$t32 = ($l2 !== 143);
if ($t32) { break 8; }
C4308::f4308(($l4 + 8) & 0xFFFFFFFF, $l1);
$t33 = $l4 + 12; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
C3555::f3555(($l4 + 32) & 0xFFFFFFFF, 2, unpack('V', $__astroCompiler_M, $t33)[1]);
break 8;
} while (false);
do {
do {
$t34 = $l1 + 296; if ($t34 < 0 || $t34 + 1 > $__astroCompiler_N) __oob($t34);
$l2 = ord($__astroCompiler_M[$t34]);
$t35 = ($l2 === 109);
if ($t35) { break 1; }
$t36 = ($l2 === 143);
if ($t36) { break 2; }
C3512::f3512($l0, $l1);
break 12;
} while (false);
$t37 = ($l3 === 0);
if ($t37) { break 6; }
$t38 = $l1 + 552; if ($t38 < 0 || $t38 + 1 > $__astroCompiler_N) __oob($t38);
$t39 = (ord($__astroCompiler_M[$t38])) & 1;
if ($t39) { break 4; }
break 6;
} while (false);
$t40 = ($l3 === 0);
if ($t40) { break 4; }
$t41 = $l1 + 552; if ($t41 < 0 || $t41 + 1 > $__astroCompiler_N) __oob($t41);
$t42 = (((ord($__astroCompiler_M[$t41])) & 1) === 0);
if ($t42) { break 4; }
$t43 = C4313::f4313($l5, $l7);
C3573::f3573(($l1 + 320) & 0xFFFFFFFF, $t43);
break 4;
} while (false);
C4279::f4279(($l4 + 48) & 0xFFFFFFFF, $l1, $l3);
C4041::f4041(($l4 + 32) & 0xFFFFFFFF, ($l4 + 48) & 0xFFFFFFFF);
break 6;
} while (false);
C7216::f7216();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t44 = C4313::f4313($l5, $l7);
C3573::f3573(($l1 + 320) & 0xFFFFFFFF, $t44);
break 2;
} while (false);
C4308::f4308(($l4 + 24) & 0xFFFFFFFF, $l1);
$t45 = $l4 + 28; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
C3555::f3555(($l4 + 32) & 0xFFFFFFFF, 2, unpack('V', $__astroCompiler_M, $t45)[1]);
break 2;
} while (false);
C4279::f4279(($l4 + 48) & 0xFFFFFFFF, $l1, $l3);
C4041::f4041(($l4 + 32) & 0xFFFFFFFF, ($l4 + 48) & 0xFFFFFFFF);
} while (false);
$t46 = $l1 + 552; if ($t46 < 0 || $t46 + 1 > $__astroCompiler_N) __oob($t46);
$t47 = ((ord($__astroCompiler_M[$t46])) !== 1);
if ($t47) { break 1; }
$t48 = $l3;
if ($t48) { break 1; }
$t49 = $l4 + 36; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$t50 = ((unpack('V', $__astroCompiler_M, $t49)[1]) !== 1);
if ($t50) { break 1; }
C5931::f5931(($l4 + 16) & 0xFFFFFFFF, ($l4 + 32) & 0xFFFFFFFF);
$t51 = $l4 + 20; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$t52 = ((unpack('V', $__astroCompiler_M, $t51)[1]) === 0);
if ($t52) { break 2; }
$t53 = $l4 + 16; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
C6179::f6179(($l4 + 48) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t53)[1]);
do {
$t54 = $l4 + 56; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$t55 = ((unpack('V', $__astroCompiler_M, $t54)[1]) !== 4);
if ($t55) { break 1; }
$t56 = $l4 + 52; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$t57 = (unpack('V', $__astroCompiler_M, $t56)[1]); if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$t58 = ((unpack('V', $__astroCompiler_M, $t57)[1]) === 1701869940);
if ($t58) { break 4; }
} while (false);
C3759::f3759(($l4 + 48) & 0xFFFFFFFF);
} while (false);
C3552::f3552($l1, 40);
$t59 = $l4 + 40; if ($t59 < 0 || $t59 + 8 > $__astroCompiler_N) __oob($t59);
$t60 = $l0 + 8; $t61 = unpack('P', $__astroCompiler_M, $t59)[1]; if ($t60 < 0 || $t60 + 8 > $__astroCompiler_N) __oob($t60);
__st64($__astroCompiler_M, $t60, $t61);
$t62 = $l4 + 32; if ($t62 < 0 || $t62 + 8 > $__astroCompiler_N) __oob($t62);
$t63 = $l0; $t64 = unpack('P', $__astroCompiler_M, $t62)[1]; if ($t63 < 0 || $t63 + 8 > $__astroCompiler_N) __oob($t63);
__st64($__astroCompiler_M, $t63, $t64);
break 3;
} while (false);
C11779::f11779(0, 0, 1115588);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C3759::f3759(($l4 + 48) & 0xFFFFFFFF);
$t65 = $l4 + 40; if ($t65 < 0 || $t65 + 8 > $__astroCompiler_N) __oob($t65);
$t66 = $l0 + 8; $t67 = unpack('P', $__astroCompiler_M, $t65)[1]; if ($t66 < 0 || $t66 + 8 > $__astroCompiler_N) __oob($t66);
__st64($__astroCompiler_M, $t66, $t67);
$t68 = $l4 + 32; if ($t68 < 0 || $t68 + 8 > $__astroCompiler_N) __oob($t68);
$t69 = $l0; $t70 = unpack('P', $__astroCompiler_M, $t68)[1]; if ($t69 < 0 || $t69 + 8 > $__astroCompiler_N) __oob($t69);
__st64($__astroCompiler_M, $t69, $t70);
} while (false);
$__astroCompiler_G0 = ($l4 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
