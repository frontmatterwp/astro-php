<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C921 {
public static function f921($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
do {
do {
do {
do {
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) + 4294967248) & 0xFFFFFFFF;
if ($t1 === 0) { break 2; } elseif ($t1 === 1) { break 1; } else { break 4; }
} while (false);
$t2 = $l1 + 12; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l3 = unpack('V', $__astroCompiler_M, $t2)[1];
$l4 = ($l3 + 8) & 0xFFFFFFFF;
$t3 = C873::f873($l4);
$t4 = $t3;
if ($t4) { break 2; }
break 3;
} while (false);
$t5 = $l1 + 12; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l3 = unpack('V', $__astroCompiler_M, $t5)[1];
$l4 = ($l3 + 8) & 0xFFFFFFFF;
$t6 = C873::f873($l4);
$t7 = ($t6 === 0);
if ($t7) { break 2; }
$l5 = ($l0 + 144) & 0xFFFFFFFF;
C11382::f11382($l5, 1083705, 1);
C865::f865($l0, $l4);
C11382::f11382($l5, 1080236, 1);
$t8 = $l3 + 28; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$l4 = ord($__astroCompiler_M[$t8]);
C11382::f11382($l5, ($l4) ? 1083846 : 1083709, ($l4) ? 3 : 1);
C772::f772($l0, ($l3 + 16) & 0xFFFFFFFF);
C11382::f11382($l5, 1083710, 1);
break 3;
} while (false);
$l5 = ($l0 + 144) & 0xFFFFFFFF;
C11382::f11382($l5, 1083705, 1);
C865::f865($l0, $l4);
C11382::f11382($l5, 1080236, 1);
$t9 = $l3 + 44; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$l4 = ord($__astroCompiler_M[$t9]);
C11382::f11382($l5, ($l4) ? 1083850 : 1083849, ($l4) ? 2 : 1);
$t10 = $l3 + 24; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = $l3 + 28; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
C11382::f11382($l5, unpack('V', $__astroCompiler_M, $t10)[1], unpack('V', $__astroCompiler_M, $t11)[1]);
break 2;
} while (false);
C777::f777($l0, ($l1 + 8) & 0xFFFFFFFF);
} while (false);
do {
$t12 = $l1 + 40; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$t13 = ((ord($__astroCompiler_M[$t12])) === 0);
if ($t13) { break 1; }
C11382::f11382(($l0 + 144) & 0xFFFFFFFF, 1083850, 2);
} while (false);
$l4 = ($l0 + 144) & 0xFFFFFFFF;
C11382::f11382($l4, 1083705, 1);
C5931::f5931(($l2 + 8) & 0xFFFFFFFF, ($l1 + 20) & 0xFFFFFFFF);
$t14 = $l2 + 12; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l3 = ((unpack('V', $__astroCompiler_M, $t14)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t15 = $l2 + 8; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l1 = unpack('V', $__astroCompiler_M, $t15)[1];
$l5 = 1;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t16 = ($l3 === 0);
if ($t16) { break 2; }
do {
$t17 = $l5 & 1;
if ($t17) { break 1; }
C11382::f11382($l4, 1081542, 2);
} while (false);
$l5 = $l1;
do {
$t18 = $l1; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$t19 = ((ord($__astroCompiler_M[$t18])) !== 64);
if ($t19) { break 1; }
C11382::f11382($l4, 1083711, 3);
$t20 = (($l1 + 4) & 0xFFFFFFFF); if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l5 = ((unpack('V', $__astroCompiler_M, $t20)[1]) + 8) & 0xFFFFFFFF;
} while (false);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
C865::f865($l0, $l5);
$l3 = ($l3 + 4294967288) & 0xFFFFFFFF;
$l5 = 0;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11382::f11382($l4, 1080236, 1);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
