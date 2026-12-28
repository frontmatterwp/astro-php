<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4785 {
public static function f4785($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = (unpack('V', $__astroCompiler_M, $t0)[1]); if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l2 = ord($__astroCompiler_M[$t1]);
$t2 = $l0; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l3 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l3 + 12; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l4 = unpack('V', $__astroCompiler_M, $t3)[1];
do {
do {
do {
do {
$t4 = $l3 + 8; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$l3 = ord($__astroCompiler_M[$t4]);
$t5 = ($l3 + 4294967248) & 0xFFFFFFFF;
if ($t5 === 0) { break 2; } elseif ($t5 === 1) { break 3; } elseif ($t5 === 2) { break 4; } else { break 1; }
} while (false);
$t6 = $l0 + 4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = (unpack('V', $__astroCompiler_M, $t6)[1]); if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$l0 = ord($__astroCompiler_M[$t7]);
do {
do {
$t8 = $l3;
if ($t8 === 0) { break 1; } elseif ($t8 === 1) { break 2; } else { break 1; }
} while (false);
C4786::f4786($l4, $l1, $l0, $l2);
return;
} while (false);
C4787::f4787($l4, $l1, $l0, $l2);
return;
} while (false);
C4788::f4788($l4, $l1, $l0, $l2);
return;
} while (false);
C4789::f4789($l4, $l1, $l0, $l2);
return;
} while (false);
C4790::f4790($l4, $l1, $l0, $l2);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
