<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10125 {
public static function f10125($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
do {
$t0 = ($l0 === $l1);
if ($t0) { break 1; }
$l3 = __divu((($l1 - $l0) & 0xFFFFFFFF), 28);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l1 = 1214444;
do {
do {
do {
do {
do {
$t1 = $l0; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l4 = ord($__astroCompiler_M[$t1]);
$l4 = (($l4 > 5)) ? (($l4 + 4294967291) & 0xFFFFFFFF) : 0;
$t2 = $l4;
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 5; } elseif ($t2 === 2) { break 2; } elseif ($t2 === 3) { break 3; } elseif ($t2 === 4) { break 4; } else { break 1; }
} while (false);
$t3 = (($l0 + 24) & 0xFFFFFFFF); if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l4 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = (($l0 + 20) & 0xFFFFFFFF); if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l1 = unpack('V', $__astroCompiler_M, $t4)[1];
break 4;
} while (false);
$l1 = 1214445;
$l4 = 1;
break 3;
} while (false);
$l1 = 1214446;
$l4 = 2;
break 2;
} while (false);
$t5 = (($l0 + 8) & 0xFFFFFFFF); if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l4 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = (($l0 + 4) & 0xFFFFFFFF); if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l1 = unpack('V', $__astroCompiler_M, $t6)[1];
} while (false);
C11570::f11570($l2, $l1, $l4);
$l0 = ($l0 + 28) & 0xFFFFFFFF;
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
$t7 = $l3;
if ($t7) { continue 1; }
break;
}
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
