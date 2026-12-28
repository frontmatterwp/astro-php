<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11463 {
public static function f11463($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l2 + 20; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
C11467::f11467(($l2 + 4) & 0xFFFFFFFF, $l0);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C11464::f11464(($l2 + 24) & 0xFFFFFFFF, $l1);
do {
do {
do {
$t2 = $l2 + 24; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l0 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = ($l0 === 4294967295);
if ($t3) { break 1; }
$l0 = (($l0 > 1)) ? (($l0 + 4294967266) & 0xFFFFFFFF) : 4294967277;
$t4 = ($l0 > 2);
if ($t4) { break 3; }
$t5 = $l2 + 8; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = $l2 + 20; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l3 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l3;
$l3 = (int)(($l3 > 16));
$l4 = ($l3) ? (unpack('V', $__astroCompiler_M, $t5)[1]) : $t7;
$t8 = ($l4 === 0);
if ($t8) { break 2; }
$t9 = $l2 + 4; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l5 = ((((($l3) ? (unpack('V', $__astroCompiler_M, $t9)[1]) : (($l2 + 4) & 0xFFFFFFFF)) + $l4) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
$t10 = ($l5 === 0);
if ($t10) { break 2; }
$t11 = $l5; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$t12 = ((ord($__astroCompiler_M[$t11])) !== ($l0 & 255));
if ($t12) { break 3; }
$t13 = (((($l2 + 4) & 0xFFFFFFFF) + (($l3) ? 4 : 16)) & 0xFFFFFFFF); $t14 = ($l4 + 4294967295) & 0xFFFFFFFF; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l2 + 8; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = $l2 + 20; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l0 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = (($l0 > 16)) ? (unpack('V', $__astroCompiler_M, $t15)[1]) : $l0;
if ($t17) { break 3; }
} while (false);
C11424::f11424(($l2 + 24) & 0xFFFFFFFF);
C11477::f11477(($l2 + 4) & 0xFFFFFFFF);
$__astroCompiler_G0 = ($l2 + 48) & 0xFFFFFFFF;
return;
} while (false);
C11809::f11809(1232080);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t18 = C9900::f9900(($l2 + 24) & 0xFFFFFFFF);
$l0 = $t18;
$t19 = (($l0 & 255) === 255);
if ($t19) { break 1; }
C11467::f11467(($l2 + 4) & 0xFFFFFFFF, $l0);
} while (false);
C11424::f11424(($l2 + 24) & 0xFFFFFFFF);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
