<?php
namespace AstroPHP\Internal\Generated;
final class C27 {
public static function f27($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
do {
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ord($__astroPHP_M[$t0]);
if ($t1 === 0) { break 6; } elseif ($t1 === 1) { break 1; } elseif ($t1 === 2) { break 2; } elseif ($t1 === 3) { break 3; } elseif ($t1 === 4) { break 4; } elseif ($t1 === 5) { break 5; } elseif ($t1 === 6) { break 6; } elseif ($t1 === 7) { break 6; } else { break 6; }
} while (false);
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
C28::f28($l0, unpack('V', $__astroPHP_M, $t2)[1]);
break 5;
} while (false);
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
C1615::f1615(($l2 + 8) & 0xFFFFFFFF, ((unpack('V', $__astroPHP_M, $t3)[1]) + 20) & 0xFFFFFFFF);
$t4 = $l2 + 12; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l1 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = ($l1 === 0);
if ($t5) { break 4; }
$l1 = ($l1 << (3 & 31)) & 0xFFFFFFFF;
$t6 = $l2 + 8; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l3 = unpack('V', $__astroPHP_M, $t6)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
C27::f27($l0, $l3);
$l4 = ($l1 + 4294967288) & 0xFFFFFFFF;
$l1 = $l4;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$t7 = $l4;
if ($t7) { continue 1; }
break 5;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t8 = $l1 + 4; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l1 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l1 + 8; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$t10 = ((ord($__astroPHP_M[$t9])) === 64);
if ($t10) { break 3; }
C10::f10($l0, ($l1 + 8) & 0xFFFFFFFF);
break 3;
} while (false);
$t11 = $l1 + 4; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
C10::f10($l0, ((unpack('V', $__astroPHP_M, $t11)[1]) + 8) & 0xFFFFFFFF);
break 2;
} while (false);
$t12 = $l1 + 4; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
C29::f29($l0, ((unpack('V', $__astroPHP_M, $t12)[1]) + 8) & 0xFFFFFFFF);
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
