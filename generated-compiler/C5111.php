<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5111 {
public static function f5111($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l2 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$l3 = ($l1 + 60) & 0xFFFFFFFF;
C5112::f5112($l3);
C5113::f5113($l1);
$l4 = ($l1 + 12) & 0xFFFFFFFF;
C5113::f5113($l4);
$l5 = ($l1 + 76) & 0xFFFFFFFF;
C5112::f5112($l5);
$l6 = ($l1 + 36) & 0xFFFFFFFF;
do {
do {
do {
$t0 = $l1 + 36; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l1 + 44; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l7 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = ((unpack('V', $__astroCompiler_M, $t0)[1]) <= $l7);
if ($t2) { break 1; }
C5114::f5114(($l2 + 24) & 0xFFFFFFFF, $l6, $l7, 24);
$t3 = $l2 + 24; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l7 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = ($l7 !== 4294967295);
if ($t4) { break 2; }
} while (false);
$l7 = ($l1 + 48) & 0xFFFFFFFF;
do {
$t5 = $l1 + 48; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l8 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = ($l8 === 4294967295);
if ($t6) { break 1; }
$t7 = $l1 + 56; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l9 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = ($l8 <= $l9);
if ($t8) { break 1; }
C5114::f5114(($l2 + 16) & 0xFFFFFFFF, $l7, $l9, 32);
$t9 = $l2 + 16; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l8 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = ($l8 !== 4294967295);
if ($t10) { break 3; }
} while (false);
$t11 = $l1; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
$t12 = $l0; $t13 = unpack('P', $__astroCompiler_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
__st64($__astroCompiler_M, $t12, $t13);
$t14 = $l1 + 8; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = $l0 + 8; $t16 = unpack('V', $__astroCompiler_M, $t14)[1]; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l4; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
$t18 = $l0 + 12; $t19 = unpack('P', $__astroCompiler_M, $t17)[1]; if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
__st64($__astroCompiler_M, $t18, $t19);
$t20 = $l4 + 8; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = $l0 + 20; $t22 = unpack('V', $__astroCompiler_M, $t20)[1]; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l1 + 24; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
$t24 = $l0 + 24; $t25 = unpack('P', $__astroCompiler_M, $t23)[1]; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
__st64($__astroCompiler_M, $t24, $t25);
$t26 = $l1 + 32; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$t27 = $l0 + 32; $t28 = unpack('V', $__astroCompiler_M, $t26)[1]; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroCompiler_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroCompiler_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l1 + 92; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
$l10 = unpack('P', $__astroCompiler_M, $t29)[1];
$t30 = $l6 + 8; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$t31 = $l2 + 40; $t32 = unpack('V', $__astroCompiler_M, $t30)[1]; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255); $__astroCompiler_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroCompiler_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroCompiler_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l6; if ($t33 < 0 || $t33 + 8 > $__astroCompiler_N) __oob($t33);
$t34 = $l2 + 32; $t35 = unpack('P', $__astroCompiler_M, $t33)[1]; if ($t34 < 0 || $t34 + 8 > $__astroCompiler_N) __oob($t34);
__st64($__astroCompiler_M, $t34, $t35);
C5115::f5115(($l2 + 8) & 0xFFFFFFFF, ($l2 + 32) & 0xFFFFFFFF);
$t36 = $l2 + 8; if ($t36 < 0 || $t36 + 8 > $__astroCompiler_N) __oob($t36);
$l11 = unpack('P', $__astroCompiler_M, $t36)[1];
$t37 = $l0 + 92; $t38 = $l10; if ($t37 < 0 || $t37 + 8 > $__astroCompiler_N) __oob($t37);
__st64($__astroCompiler_M, $t37, $t38);
$t39 = $l0 + 84; $t40 = $l11; if ($t39 < 0 || $t39 + 8 > $__astroCompiler_N) __oob($t39);
__st64($__astroCompiler_M, $t39, $t40);
$t41 = $l0 + 36; $t42 = 4294967295; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255); $__astroCompiler_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroCompiler_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroCompiler_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l0 + 72; $t44 = 4294967295; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255); $__astroCompiler_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroCompiler_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroCompiler_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l0 + 60; $t46 = 4294967295; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$__astroCompiler_M[$t45] = chr($t46 & 255); $__astroCompiler_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroCompiler_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroCompiler_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l7 + 8; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$t48 = $l0 + 56; $t49 = unpack('V', $__astroCompiler_M, $t47)[1]; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255); $__astroCompiler_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroCompiler_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroCompiler_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l7; if ($t50 < 0 || $t50 + 8 > $__astroCompiler_N) __oob($t50);
$t51 = $l0 + 48; $t52 = unpack('P', $__astroCompiler_M, $t50)[1]; if ($t51 < 0 || $t51 + 8 > $__astroCompiler_N) __oob($t51);
__st64($__astroCompiler_M, $t51, $t52);
C5116::f5116($l3);
C5116::f5116($l5);
$__astroCompiler_G0 = ($l2 + 48) & 0xFFFFFFFF;
return;
} while (false);
$t53 = $l2 + 28; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
C11727::f11727($l7, unpack('V', $__astroCompiler_M, $t53)[1]);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t54 = $l2 + 20; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
C11727::f11727($l8, unpack('V', $__astroCompiler_M, $t54)[1]);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
