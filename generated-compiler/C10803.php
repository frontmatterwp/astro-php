<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10803 {
public static function f10803($l0) {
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
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) + 4294967294) & 0xFFFFFFFF;
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } elseif ($t1 === 3) { break 4; } else { break 5; }
} while (false);
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = (unpack('V', $__astroCompiler_M, $t2)[1]); if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$s0 = (((unpack('V', $__astroCompiler_M, $t3)[1]) < 2)) ? 4096 : 2048;
return $s0;
} while (false);
$t4 = $l0 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = (unpack('V', $__astroCompiler_M, $t4)[1]); if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$s0 = (((unpack('V', $__astroCompiler_M, $t5)[1]) === 2)) ? 9216 : 1024;
return $s0;
} while (false);
$s0 = 32768;
return $s0;
} while (false);
$t6 = $l0 + 4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = C10803::f10803(unpack('V', $__astroCompiler_M, $t6)[1]);
$t8 = $l0 + 8; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = C10803::f10803(unpack('V', $__astroCompiler_M, $t8)[1]);
$l1 = ($t7 | $t9) | 1048576;
} while (false);
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
