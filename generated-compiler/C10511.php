<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10511 {
public static function f10511($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$l4 = ((__s32($l3) < __s32(0))) ? ($l3 ^ 2147483648) : 2;
$l2 = __mul32($l2, 24);
$l5 = ($l0 + 4) & 0xFFFFFFFF;
$l6 = ($l0 + 12) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t1 = ($l2 === 0);
if ($t1) { break 1; }
$t2 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l3 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = ((((__s32($l3) < __s32(0))) ? ($l3 ^ 2147483648) : 2) !== $l4);
if ($t3) { break 2; }
do {
do {
do {
$t4 = $l4;
if ($t4 === 0) { break 3; } elseif ($t4 === 1) { break 1; } elseif ($t4 === 2) { break 2; } else { break 3; }
} while (false);
$t5 = C992::f992(($l1 + 4) & 0xFFFFFFFF, $l5);
$t6 = ($t5 === 0);
if ($t6) { break 4; }
break 3;
} while (false);
$t7 = C992::f992($l1, $l0);
$t8 = ($t7 === 0);
if ($t8) { break 3; }
$t9 = C992::f992(($l1 + 12) & 0xFFFFFFFF, $l6);
$t10 = $t9;
if ($t10) { break 2; }
break 3;
} while (false);
$t11 = C992::f992(($l1 + 4) & 0xFFFFFFFF, $l5);
$t12 = ($t11 === 0);
if ($t12) { break 2; }
} while (false);
$s0 = (int)(($l2 !== 0));
return $s0;
} while (false);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
$l2 = ($l2 + 4294967272) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
