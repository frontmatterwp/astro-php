<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4002 {
public static function f4002($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l1 + 48; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1 + 56; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l5 = unpack('V', $__astroCompiler_M, $t1)[1];
$l6 = 4294967295;
do {
do {
do {
$t2 = (($l2 & 255) + 4294967155) & 0xFFFFFFFF;
if ($t2 === 0) { break 3; } elseif ($t2 === 1) { break 2; } else { break 1; }
} while (false);
C11753::f11753(1113514, 40, 1116564);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = 4294967294;
} while (false);
$t3 = $l1 + 64; $t4 = ((($l5 - $l4) & 0xFFFFFFFF) + $l6) & 0xFFFFFFFF; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
C4487::f4487(($l3 + 8) & 0xFFFFFFFF, $l1);
$t5 = $l3 + 8; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l6 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l3 + 12; if ($t6 < 0 || $t6 + 2 > $__astroCompiler_N) __oob($t6);
$l2 = (ord($__astroCompiler_M[$t6]) | (ord($__astroCompiler_M[$t6 + 1]) << 8));
C3984::f3984($l0, $l1, 161);
$t7 = $l0 + 20; $t8 = $l2; if ($t7 < 0 || $t7 + 2 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255);
$t9 = $l0 + 16; $t10 = $l6; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
