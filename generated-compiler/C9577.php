<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9577 {
public static function f9577($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l0 = unpack('V', $__astroCompiler_M, $t1)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t2 = ($l1 === 0);
if ($t2) { break 1; }
$t3 = $l0; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = (__s32((unpack('V', $__astroCompiler_M, $t3)[1])) <= __s32(2147483662));
if ($t4) { break 2; }
C7461::f7461($l0);
break 2;
} while (false);
return;
} while (false);
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$l0 = ($l0 + 16) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
