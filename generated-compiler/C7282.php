<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7282 {
public static function f7282($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$l3 = ($l0 + 12) & 0xFFFFFFFF;
$t0 = $l0 + 16; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l0 + 28; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
$l4 = (((($l4 > 4)) ? (unpack('V', $__astroCompiler_M, $t0)[1]) : $l4) + 4294967294) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t2 = ($l4 !== 4294967295);
if ($t2) { break 1; }
$t3 = C7284::f7284($l3);
$l4 = $t3;
$t4 = ($l4 === 0);
if ($t4) { break 5; }
$t5 = $l2 + 12; $t6 = $l4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l1;
if ($t7) { break 3; }
break 8;
} while (false);
$t8 = C7284::f7284($l3);
$l5 = $t8;
$t9 = ($l5 === 0);
if ($t9) { break 5; }
$t10 = C7285::f7285($l3, $l4, 1196196);
$t11 = C7254::f7254($t10);
$l6 = $t11;
$t12 = $l6; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$t13 = ((ord($__astroCompiler_M[$t12])) === 0);
if ($t13) { break 3; }
C7286::f7286(($l2 + 24) & 0xFFFFFFFF, ($l5 + 8) & 0xFFFFFFFF);
$t14 = $l2 + 56; $t15 = $l5; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
C7287::f7287(($l6 + 8) & 0xFFFFFFFF, ($l2 + 24) & 0xFFFFFFFF);
$l4 = ($l4 + 4294967295) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t16 = C7254::f7254(($l2 + 12) & 0xFFFFFFFF);
$t17 = C7288::f7288($t16);
$t18 = $l0 + 32; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l4 = unpack('V', $__astroCompiler_M, $t18)[1];
$t19 = ($l4 > 470);
if ($t19) { break 4; }
$t20 = C7238::f7238(($l2 + 12) & 0xFFFFFFFF);
$t21 = ($l4 === $t20);
if ($t21) { break 4; }
$t22 = C7289::f7289(($l2 + 12) & 0xFFFFFFFF);
$l5 = $t22;
do {
do {
$t23 = C7238::f7238(($l2 + 12) & 0xFFFFFFFF);
$t24 = $l0 + 32; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l4 = ($t23 - (unpack('V', $__astroCompiler_M, $t24)[1])) & 0xFFFFFFFF;
$t25 = C7238::f7238(($l2 + 12) & 0xFFFFFFFF);
$t26 = ($l4 > $t25);
if ($t26) { break 1; }
$t27 = $l2 + 16; $t28 = $l4; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroCompiler_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroCompiler_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = C7238::f7238(($l2 + 12) & 0xFFFFFFFF);
$t30 = ($l4 <= $t29);
if ($t30) { break 2; }
$t31 = C7238::f7238(($l2 + 12) & 0xFFFFFFFF);
$t32 = $l2 + 20; $t33 = $t31; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l2 + 36; $t35 = 13; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l2 + 28; $t37 = 13; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l2 + 32; $t39 = ($l2 + 20) & 0xFFFFFFFF; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l2 + 24; $t41 = ($l2 + 16) & 0xFFFFFFFF; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
C11769::f11769(1049690, ($l2 + 24) & 0xFFFFFFFF, 1196548);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t42 = C7238::f7238(($l2 + 12) & 0xFFFFFFFF);
$t43 = $l2 + 32; $t44 = $t42; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255); $__astroCompiler_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroCompiler_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroCompiler_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l2 + 28; $t46 = $l4; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$__astroCompiler_M[$t45] = chr($t46 & 255); $__astroCompiler_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroCompiler_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroCompiler_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l2 + 24; $t48 = 0; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255); $__astroCompiler_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroCompiler_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroCompiler_M[$t47 + 3] = chr(($t48 >> 24) & 255);
C11813::f11813(1196624, 43, ($l2 + 24) & 0xFFFFFFFF, 1196608, 1196532);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t49 = $l2 + 12; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
C7290::f7290(($l2 + 24) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t49)[1]) + 8) & 0xFFFFFFFF, $l4);
$t50 = $l2 + 40; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$l6 = unpack('V', $__astroCompiler_M, $t50)[1];
$t51 = $l2 + 24; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$t52 = $l2 + 28; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$t53 = $l2 + 32; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$t54 = C7291::f7291(unpack('V', $__astroCompiler_M, $t51)[1], unpack('V', $__astroCompiler_M, $t52)[1], ($l4 - (unpack('V', $__astroCompiler_M, $t53)[1])) & 0xFFFFFFFF);
$l4 = $t54;
$t55 = C7254::f7254(($l2 + 12) & 0xFFFFFFFF);
$t56 = C7292::f7292($t55, ($l5 - (($l4 + $l6) & 0xFFFFFFFF)) & 0xFFFFFFFF);
break 4;
} while (false);
C11753::f11753(1196212, 40, 1196252);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11809::f11809(1196164);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11809::f11809(1196180);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C7293::f7293(($l2 + 12) & 0xFFFFFFFF);
$t57 = $l2 + 12; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$l4 = unpack('V', $__astroCompiler_M, $t57)[1];
} while (false);
C7294::f7294($l3);
C5704::f5704($l0);
$__astroCompiler_G0 = ($l2 + 64) & 0xFFFFFFFF;
return $l4;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
