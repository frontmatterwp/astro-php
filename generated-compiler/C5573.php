<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5573 {
public static function f5573($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l0 + 321; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = (ord($__astroCompiler_M[$t0])) & 2;
if ($t1) { break 1; }
$t2 = $l0 + 321; $t3 = 2; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255);
} while (false);
do {
do {
do {
do {
do {
do {
$t4 = $l1; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = ord($__astroCompiler_M[$t4]);
if ($t5 === 0) { break 1; } elseif ($t5 === 1) { break 2; } elseif ($t5 === 2) { break 3; } elseif ($t5 === 3) { break 4; } elseif ($t5 === 4) { break 5; } else { break 6; }
} while (false);
$t6 = $l1 + 4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
C5511::f5511($l0, unpack('V', $__astroCompiler_M, $t6)[1]);
return;
} while (false);
$t7 = $l1 + 4; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
C5532::f5532($l0, unpack('V', $__astroCompiler_M, $t7)[1]);
return;
} while (false);
$t8 = $l1 + 4; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
C5533::f5533($l0, unpack('V', $__astroCompiler_M, $t8)[1]);
return;
} while (false);
$t9 = $l1 + 4; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
C5518::f5518($l0, unpack('V', $__astroCompiler_M, $t9)[1]);
return;
} while (false);
$t10 = $l1 + 4; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
C5534::f5534($l0, unpack('V', $__astroCompiler_M, $t10)[1]);
return;
} while (false);
$t11 = C5600::f5600($l1);
C5519::f5519($l0, $t11);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
