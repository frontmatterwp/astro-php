<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6080 {
public static function f6080($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l4 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
C6019::f6019(($l4 + 8) & 0xFFFFFFFF, $l0, $l1, $l3, 1155956);
$t0 = $l4 + 20; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l5 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l4 + 16; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l6 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l4 + 8; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l1 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l4 + 12; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
C6006::f6006(($l4 + 8) & 0xFFFFFFFF, $l1, ($l1 + (((unpack('V', $__astroCompiler_M, $t3)[1]) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l2, $l3);
$l2 = 0;
$t4 = $l4 + 28; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l3 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l4 + 24; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l0 = unpack('V', $__astroCompiler_M, $t5)[1];
$l1 = ($l3 - $l0) & 0xFFFFFFFF;
$l1 = (($l1 > $l3)) ? 0 : $l1;
$l3 = ($l0 << (2 & 31)) & 0xFFFFFFFF;
$t6 = $l4 + 16; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l7 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l4 + 8; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l8 = unpack('V', $__astroCompiler_M, $t7)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t8 = ($l1 === 0);
if ($t8) { break 2; }
$l0 = ($l8 + $l3) & 0xFFFFFFFF;
$t9 = (($l7 + $l3) & 0xFFFFFFFF); if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l9 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l0; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = $l0;
$l0 = ($l9 + (unpack('V', $__astroCompiler_M, $t10)[1])) & 0xFFFFFFFF;
$l2 = ($l0 + ($l2 & 255)) & 0xFFFFFFFF;
$t12 = $t11; $t13 = $l2; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$l2 = (((int)(($l0 < $l9))) | ((int)(($l2 < $l0)))) & 1;
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$l3 = ($l3 + 4) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l0 = 0;
do {
$t14 = (($l2 & 255) === 0);
if ($t14) { break 1; }
$l3 = ($l5 << (2 & 31)) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t15 = $l3;
if ($t15) { break 1; }
$l0 = 1;
break 3;
} while (false);
$t16 = $l6; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l1 = ((unpack('V', $__astroCompiler_M, $t16)[1]) + 1) & 0xFFFFFFFF;
$t17 = $l6; $t18 = $l1; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$l3 = ($l3 + 4294967292) & 0xFFFFFFFF;
$l6 = ($l6 + 4) & 0xFFFFFFFF;
$t19 = ($l1 === 0);
if ($t19) { continue 1; }
break;
}
} while (false);
$__astroCompiler_G0 = ($l4 + 32) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
