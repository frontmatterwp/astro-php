<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11662 {
public static function f11662($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = unpack('V', $__astroCompiler_M, $t0)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t1 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l2 = unpack('V', $__astroCompiler_M, $t1)[1];
$l3 = $l2 & 2147483647;
$l4 = (($l3 === 2147483647)) ? 0 : ((($l3 === 1)) ? 0 : (($l2 + 4294967295) & 0xFFFFFFFF));
$t2 = $l0; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l5 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l0; $t4 = (($l5 === $l2)) ? $l4 : $l5; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l6 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = ($l5 !== $l2);
if ($t6) { continue 1; }
break;
}
do {
$t7 = $l4;
if ($t7) { break 1; }
do {
$t8 = $l6;
if ($t8) { break 1; }
$t9 = (__s32($l2) > __s32(4294967295));
if ($t9) { break 2; }
} while (false);
C11661::f11661($l0, $l3, $l1 ^ 128);
} while (false);
return 0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
