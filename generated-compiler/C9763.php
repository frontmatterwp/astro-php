<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9763 {
public static function f9763($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
do {
do {
do {
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l3 + 4294967295) & 0xFFFFFFFF;
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } else { break 3; }
} while (false);
$t2 = C10436::f10436($l1, 0, 1214448);
C10279::f10279(($l0 + 4) & 0xFFFFFFFF, $t2);
$t3 = $l0; $t4 = 4294967294; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
break 3;
} while (false);
$t5 = C10436::f10436($l1, 0, 1214464);
$t6 = C10436::f10436($l1, 1, 1214480);
C7642::f7642(($l0 + 4) & 0xFFFFFFFF, $t5, $t6);
$t7 = $l0; $t8 = 4294967294; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
break 2;
} while (false);
do {
do {
$t9 = ($l3 === 0);
if ($t9) { break 1; }
$t10 = $l1 + 4; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l1 = unpack('V', $__astroCompiler_M, $t10)[1];
C7645::f7645(($l2 + 4) & 0xFFFFFFFF, $l1);
$t11 = $l2 + 4; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l4 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = ($l4 === 4294967295);
if ($t12) { break 2; }
$l3 = ((__mul32($l3, 12)) + 4294967284) & 0xFFFFFFFF;
$l1 = ($l1 + 12) & 0xFFFFFFFF;
$t13 = $l2 + 8; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
$l5 = unpack('P', $__astroCompiler_M, $t13)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t14 = ($l3 === 0);
if ($t14) { break 2; }
$t15 = $l2 + 16; $t16 = $l1; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l2 + 8; $t18 = $l5; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
__st64($__astroCompiler_M, $t17, $t18);
$t19 = $l2 + 4; $t20 = $l4; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
C7639::f7639(($l2 + 20) & 0xFFFFFFFF, ($l2 + 4) & 0xFFFFFFFF, $l1);
$l3 = ($l3 + 4294967284) & 0xFFFFFFFF;
$l1 = ($l1 + 12) & 0xFFFFFFFF;
$t21 = $l2 + 20; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l4 = unpack('V', $__astroCompiler_M, $t21)[1];
$t22 = $l2 + 24; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
$l5 = unpack('P', $__astroCompiler_M, $t22)[1];
C7614::f7614(($l2 + 4) & 0xFFFFFFFF);
$t23 = ($l4 !== 4294967295);
if ($t23) { continue 1; }
break;
}
$t24 = $l0; $t25 = -2; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
__st64($__astroCompiler_M, $t24, $t25);
break 4;
} while (false);
$t26 = $l2 + 8; $t27 = $l5; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
__st64($__astroCompiler_M, $t26, $t27);
$t28 = $l2 + 4; $t29 = $l4; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroCompiler_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroCompiler_M[$t28 + 3] = chr(($t29 >> 24) & 255);
C7647::f7647(($l0 + 4) & 0xFFFFFFFF, ($l2 + 4) & 0xFFFFFFFF);
$t30 = $l0; $t31 = 4294967294; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
C7614::f7614(($l2 + 4) & 0xFFFFFFFF);
break 3;
} while (false);
C11809::f11809(1214496);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t32 = $l0; $t33 = -2; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
__st64($__astroCompiler_M, $t32, $t33);
} while (false);
$__astroCompiler_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
