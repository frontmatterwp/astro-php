<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6534 {
public static function f6534($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = 0;
do {
$t0 = C6289::f6289(($l0 + 16) & 0xFFFFFFFF, ($l1 + 16) & 0xFFFFFFFF);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = C6282::f6282(($l0 + 36) & 0xFFFFFFFF, ($l1 + 36) & 0xFFFFFFFF);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$t4 = $l0 + 44; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l3 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l1 + 44; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = ($l3 !== (unpack('V', $__astroCompiler_M, $t5)[1]));
if ($t6) { break 1; }
$l4 = ($l3 + 1) & 0xFFFFFFFF;
$t7 = $l0 + 40; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l5 = ((unpack('V', $__astroCompiler_M, $t7)[1]) + 4294967272) & 0xFFFFFFFF;
$t8 = $l1 + 40; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l3 = unpack('V', $__astroCompiler_M, $t8)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l4 = ($l4 + 4294967295) & 0xFFFFFFFF;
$t9 = ($l4 === 0);
if ($t9) { break 2; }
$l5 = ($l5 + 24) & 0xFFFFFFFF;
$t10 = C6758::f6758($l5, $l3);
$l6 = $t10;
$l3 = ($l3 + 24) & 0xFFFFFFFF;
$t11 = $l6;
if ($t11) { continue 1; }
break 3;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t12 = $l0 + 56; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = $l1 + 56; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = C6500::f6500(((unpack('V', $__astroCompiler_M, $t12)[1]) + 8) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t13)[1]) + 8) & 0xFFFFFFFF);
$t15 = ($t14 === 0);
if ($t15) { break 1; }
$t16 = $l0 + 68; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$t17 = $l1 + 68; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$l2 = (int)(((ord($__astroCompiler_M[$t16])) === (ord($__astroCompiler_M[$t17]))));
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
