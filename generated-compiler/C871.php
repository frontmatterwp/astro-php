<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C871 {
public static function f871($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$l2 = ($l2 << (3 & 31)) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
$t1 = $l1; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ord($__astroCompiler_M[$t1]);
if ($t2) { break 4; }
$t3 = (($l1 + 4) & 0xFFFFFFFF); if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l4 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l4 + 8; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = ord($__astroCompiler_M[$t4]);
if ($t5) { break 4; }
$t6 = $l4 + 12; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = (unpack('V', $__astroCompiler_M, $t6)[1]) + 8; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
$t8 = $l3 + 8; $t9 = unpack('P', $__astroCompiler_M, $t7)[1]; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
__st64($__astroCompiler_M, $t8, $t9);
$t10 = C662::f662(($l3 + 8) & 0xFFFFFFFF, 1085548);
$t11 = $t10;
if ($t11) { break 2; }
break 4;
} while (false);
$t12 = $l0; $t13 = 4294967294; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
break 2;
} while (false);
do {
do {
$t14 = $l4 + 16; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$t15 = ord($__astroCompiler_M[$t14]);
if ($t15 === 0) { break 1; } elseif ($t15 === 1) { break 2; } else { break 4; }
} while (false);
$t16 = $l4 + 20; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
C758::f758(($l0 + 4) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t16)[1]) + 8) & 0xFFFFFFFF);
$t17 = $l0; $t18 = 4294967295; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
break 2;
} while (false);
$t19 = $l4 + 20; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l5 = unpack('V', $__astroCompiler_M, $t19)[1];
$t20 = $l5 + 8; if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$t21 = ((ord($__astroCompiler_M[$t20])) === 64);
if ($t21) { break 2; }
C94::f94($l0, ($l5 + 8) & 0xFFFFFFFF);
$t22 = $l4; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
$t23 = $l0 + 12; $t24 = unpack('P', $__astroCompiler_M, $t22)[1]; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
__st64($__astroCompiler_M, $t23, $t24);
} while (false);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
return;
} while (false);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$l2 = ($l2 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
