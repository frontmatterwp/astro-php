<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6271 {
public static function f6271($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = 0;
do {
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = ($l3 !== (unpack('V', $__astroCompiler_M, $t1)[1]));
if ($t2) { break 1; }
$t3 = $l0; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l2 = ((unpack('V', $__astroCompiler_M, $t3)[1]) + 4294967244) & 0xFFFFFFFF;
$t4 = $l1; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l0 = unpack('V', $__astroCompiler_M, $t4)[1];
$l1 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t5 = ($l3 !== $l1);
if ($t5) { break 1; }
$l1 = $l3;
break 3;
} while (false);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l2 = ($l2 + 52) & 0xFFFFFFFF;
$t6 = C6685::f6685($l2, $l0);
$l4 = $t6;
$l0 = ($l0 + 52) & 0xFFFFFFFF;
$t7 = $l4;
if ($t7) { continue 1; }
break;
}
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
} while (false);
$l2 = (int)(($l1 >= $l3));
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
