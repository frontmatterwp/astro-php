<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6194 {
public static function f6194($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l1 = 0;
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) + 4294967264) & 0xFFFFFFFF;
if ($t1 === 0) { break 8; } elseif ($t1 === 1) { break 1; } elseif ($t1 === 2) { break 2; } elseif ($t1 === 3) { break 3; } elseif ($t1 === 4) { break 4; } elseif ($t1 === 5) { break 5; } elseif ($t1 === 6) { break 6; } elseif ($t1 === 7) { break 8; } elseif ($t1 === 8) { break 7; } else { break 8; }
} while (false);
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l0 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l0 + 16; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$s0 = (unpack('V', $__astroCompiler_M, $t3)[1]) ? (($l0 + 8) & 0xFFFFFFFF) : 0;
return $s0;
} while (false);
$t4 = $l0 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l0 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l0 + 32; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$s0 = (unpack('V', $__astroCompiler_M, $t5)[1]) ? (($l0 + 24) & 0xFFFFFFFF) : 0;
return $s0;
} while (false);
$t6 = $l0 + 4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$s0 = ((unpack('V', $__astroCompiler_M, $t6)[1]) + 8) & 0xFFFFFFFF;
return $s0;
} while (false);
$t7 = $l0 + 4; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$s0 = ((unpack('V', $__astroCompiler_M, $t7)[1]) + 8) & 0xFFFFFFFF;
return $s0;
} while (false);
$t8 = $l0 + 4; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$s0 = ((unpack('V', $__astroCompiler_M, $t8)[1]) + 8) & 0xFFFFFFFF;
return $s0;
} while (false);
$t9 = $l0 + 4; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l0 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l0 + 8; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$s0 = (ord($__astroCompiler_M[$t10])) ? 0 : (($l0 + 12) & 0xFFFFFFFF);
return $s0;
} while (false);
$t11 = $l0 + 4; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l1 = ((unpack('V', $__astroCompiler_M, $t11)[1]) + 8) & 0xFFFFFFFF;
} while (false);
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
