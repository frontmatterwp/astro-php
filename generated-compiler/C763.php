<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C763 {
public static function f763($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l4 = 0;
$l5 = 0;
$l6 = 0;
do {
do {
$t0 = $l2;
if ($t0) { break 1; }
$l2 = 1;
$l3 = 0;
break 2;
} while (false);
$t1 = $l3; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
$l3 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t2 = ($l2 > 1);
if ($t2) { break 1; }
$t3 = (($l1 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l2 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = ($l2 !== $l4);
if ($t4) { break 3; }
$l2 = 0;
break 4;
} while (false);
$l5 = $l2 >> (1 & 31);
$l6 = ($l5 + $l3) & 0xFFFFFFFF;
$t5 = (($l1 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l3 = (((unpack('V', $__astroCompiler_M, $t5)[1]) > $l4)) ? $l3 : $l6;
$l2 = ($l2 - $l5) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = ($l3 + ((int)(($l2 < $l4)))) & 0xFFFFFFFF;
$l2 = 1;
} while (false);
$t6 = $l0 + 4; $t7 = $l3; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l0; $t9 = $l2; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
