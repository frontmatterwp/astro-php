<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10424 {
public static function f10424($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
do {
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1;
if ($t1) { break 1; }
$s0 = 1;
return $s0;
} while (false);
$l1 = __mul32($l1, 120);
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l0 = ((unpack('V', $__astroCompiler_M, $t2)[1]) + 4294967176) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l2 = (int)(($l1 === 0));
$t3 = ($l1 === 0);
if ($t3) { break 2; }
$l1 = ($l1 + 4294967176) & 0xFFFFFFFF;
$l0 = ($l0 + 120) & 0xFFFFFFFF;
$t4 = C10425::f10425($l0);
$t5 = $t4;
if ($t5) { continue 1; }
break;
}
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
