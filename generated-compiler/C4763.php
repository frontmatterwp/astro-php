<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4763 {
public static function f4763($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l4 = 0;
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t1 = $l0; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l0 = ord($__astroCompiler_M[$t1]);
$t2 = $l0;
if ($t2 === 0) { break 2; } elseif ($t2 === 1) { break 3; } elseif ($t2 === 2) { break 4; } elseif ($t2 === 3) { break 5; } elseif ($t2 === 4) { break 6; } else { break 1; }
} while (false);
$t3 = ($l0 + 4294967248) & 0xFFFFFFFF;
if ($t3 === 0) { break 6; } elseif ($t3 === 1) { break 7; } elseif ($t3 === 2) { break 8; } else { break 6; }
} while (false);
C4933::f4933($l4, $l1, $l0);
return;
} while (false);
C4990::f4990($l4, $l1, $l2, $l3);
return;
} while (false);
C4991::f4991($l4, $l1, $l2, $l3);
return;
} while (false);
C4787::f4787($l4, $l1, $l2, $l3);
return;
} while (false);
C4923::f4923($l4, $l1, $l0, $l3);
return;
} while (false);
C4788::f4788($l4, $l1, $l0, $l3);
return;
} while (false);
C4789::f4789($l4, $l1, $l0, $l3);
return;
} while (false);
C4790::f4790($l4, $l1, $l0, $l3);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
