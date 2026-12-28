<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C744 {
public static function f744($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
do {
do {
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l1 >= $l4);
if ($t1) { break 1; }
$l4 = 1;
$t2 = $l0; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = (((unpack('V', $__astroCompiler_M, $t2)[1]) + $l1) & 0xFFFFFFFF); if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = ord($__astroCompiler_M[$t3]);
if ($t4) { break 3; }
$t5 = $l2; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$l1 = ord($__astroCompiler_M[$t5]);
$t6 = (((($l1 + 4294967291) & 0xFFFFFFFF) & 255) < 2);
if ($t6) { break 3; }
$l4 = 0;
$t7 = $l1 & 255;
if ($t7) { break 3; }
$t8 = $l2 + 4; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l1 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l1 + 8; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l0 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l3 + 8; $t11 = $l0; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l1 + 12; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = $l3 + 12; $t14 = ($l0 + (unpack('V', $__astroCompiler_M, $t12)[1])) & 0xFFFFFFFF; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t15 = C743::f743(($l3 + 8) & 0xFFFFFFFF);
$l0 = $t15;
$l1 = ($l0 + 4294967287) & 0xFFFFFFFF;
$t16 = ($l1 > 23);
if ($t16) { break 3; }
$t17 = ((1 << ($l1 & 31)) & 0xFFFFFFFF) & 8388635;
if ($t17) { continue 1; }
break 3;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779($l1, $l4, 1083372);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t18 = ($l0 !== 4294967295);
if ($t18) { break 1; }
$l4 = 1;
break 2;
} while (false);
$l4 = 0;
} while (false);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
return $l4;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
