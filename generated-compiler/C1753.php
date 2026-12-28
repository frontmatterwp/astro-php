<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1753 {
public static function f1753($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
C1795::f1795($l0, $l1, $l2);
do {
do {
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } elseif ($t1 === 3) { break 4; } elseif ($t1 === 4) { break 5; } else { break 6; }
} while (false);
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
C1640::f1640(($l0 + 852) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t2)[1], $l2);
return;
} while (false);
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
C1661::f1661($l0, unpack('V', $__astroCompiler_M, $t3)[1], $l2);
return;
} while (false);
$t4 = $l1 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
C1662::f1662($l0, unpack('V', $__astroCompiler_M, $t4)[1], $l2);
return;
} while (false);
$t5 = $l1 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
C1664::f1664($l0, unpack('V', $__astroCompiler_M, $t5)[1], $l2);
return;
} while (false);
$t6 = $l1 + 4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
C1663::f1663($l0, unpack('V', $__astroCompiler_M, $t6)[1], $l2);
return;
} while (false);
C1667::f1667($l0, $l1, $l2);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
