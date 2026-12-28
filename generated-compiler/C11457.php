<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11457 {
public static function f11457($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l1 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t0 = $l0 + 20; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l0 + 16; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = ($l2 >= (unpack('V', $__astroCompiler_M, $t1)[1]));
if ($t2) { break 1; }
do {
do {
do {
do {
do {
$t3 = C11454::f11454($l0);
$t4 = ($t3 & 255) + 1222996; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = ord($__astroCompiler_M[$t4]);
if ($t5 === 0) { break 1; } elseif ($t5 === 1) { break 2; } elseif ($t5 === 2) { break 5; } elseif ($t5 === 3) { break 3; } elseif ($t5 === 4) { break 4; } elseif ($t5 === 5) { break 6; } else { break 1; }
} while (false);
$t6 = $l0 + 20; $t7 = ($l2 + 1) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
continue 7;
} while (false);
C11453::f11453($l0);
continue 6;
} while (false);
$t8 = C11449::f11449($l0, 1228302, 4);
$t9 = ($t8 === 0);
if ($t9) { break 3; }
$t10 = $l0 + 20; $t11 = ($l2 + 4) & 0xFFFFFFFF; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
continue 5;
} while (false);
$t12 = C11449::f11449($l0, 1228306, 3);
$t13 = ($t12 === 0);
if ($t13) { break 2; }
$t14 = $l0 + 20; $t15 = ($l2 + 3) & 0xFFFFFFFF; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
continue 4;
} while (false);
$t16 = C11449::f11449($l0, 1228300, 2);
$t17 = $t16;
if ($t17) { break 2; }
} while (false);
$__astroCompiler_G0 = ($l1 + 16) & 0xFFFFFFFF;
return;
} while (false);
C11456::f11456(($l1 + 8) & 0xFFFFFFFF, $l0);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
