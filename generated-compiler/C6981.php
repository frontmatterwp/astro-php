<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6981 {
public static function f6981($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
do {
do {
do {
do {
$t0 = $l0 & 255;
if ($t0 === 0) { break 1; } elseif ($t0 === 1) { break 2; } elseif ($t0 === 2) { break 3; } else { break 1; }
} while (false);
$t1 = $l1 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l0 = ((unpack('V', $__astroCompiler_M, $t1)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t2 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l2 = ((unpack('V', $__astroCompiler_M, $t2)[1]) + 4294967288) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l1 = (int)(($l0 !== 0));
$t3 = ($l0 === 0);
if ($t3) { break 4; }
$l0 = ($l0 + 4294967288) & 0xFFFFFFFF;
$l2 = ($l2 + 8) & 0xFFFFFFFF;
$t4 = C6921::f6921($l2);
$t5 = ($t4 === 0);
if ($t5) { continue 1; }
break 4;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t6 = $l1 + 4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l0 = ((unpack('V', $__astroCompiler_M, $t6)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t7 = $l1; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l2 = ((unpack('V', $__astroCompiler_M, $t7)[1]) + 4294967288) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l1 = (int)(($l0 === 0));
$t8 = ($l0 === 0);
if ($t8) { break 3; }
$l0 = ($l0 + 4294967288) & 0xFFFFFFFF;
$l2 = ($l2 + 8) & 0xFFFFFFFF;
$t9 = C6921::f6921($l2);
$t10 = $t9;
if ($t10) { continue 1; }
break 3;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t11 = $l1 + 4; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = unpack('V', $__astroCompiler_M, $t11)[1];
if ($t12) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$t13 = $l1; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = C6921::f6921(unpack('V', $__astroCompiler_M, $t13)[1]);
$l1 = $t14;
} while (false);
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
