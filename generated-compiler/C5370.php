<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5370 {
public static function f5370($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l0 + 32; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l3 = unpack('V', $__astroCompiler_M, $t1)[1];
$l4 = (($l3 > 8)) ? (unpack('V', $__astroCompiler_M, $t0)[1]) : $l3;
$t2 = ($l4 === 0);
if ($t2) { break 1; }
$l5 = ($l0 + 4) & 0xFFFFFFFF;
$l6 = ($l0 + 32) & 0xFFFFFFFF;
$l3 = 0;
$l7 = 4294967292;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C5371::f5371(($l2 + 8) & 0xFFFFFFFF, $l0);
do {
$t3 = $l2 + 8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l7 = ($l7 + 4) & 0xFFFFFFFF;
$t4 = C5372::f5372($l1, ((unpack('V', $__astroCompiler_M, $t3)[1]) + $l7) & 0xFFFFFFFF);
$t5 = $t4;
if ($t5) { break 1; }
$t6 = $l0; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = $l0 + 32; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l8 = (((unpack('V', $__astroCompiler_M, $t7)[1]) > 8)) ? (unpack('V', $__astroCompiler_M, $t6)[1]) : $l0;
$l7 = $l3;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l0 = ($l8 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$t8 = ($l7 < $l4);
if ($t8) { break 1; }
$t9 = $l6; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = ((((unpack('V', $__astroCompiler_M, $t9)[1]) > 8)) ? $l5 : $l6); $t11 = $l3; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
break 6;
} while (false);
$l0 = ($l0 + 4) & 0xFFFFFFFF;
$t12 = C5372::f5372($l1, $l0);
$t13 = ($t12 === 0);
if ($t13) { continue 1; }
break;
}
$t14 = $l0; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = (($l8 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t16 = unpack('V', $__astroCompiler_M, $t14)[1]; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$l3 = ($l3 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$t17 = ($l4 !== $l3);
if ($t17) { continue 1; }
break;
}
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
