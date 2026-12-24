<?php
namespace AstroPHP\Internal\Generated;
final class C309 {
public static function f309($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
do {
$t0 = $l0 + 16; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = (__s32((unpack('V', $__astroPHP_M, $t0)[1])) < __s32(2147483650));
if ($t1) { break 1; }
$l1 = ($l0 + 16) & 0xFFFFFFFF;
do {
$t2 = $l0 + 24; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l2 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = ($l2 === 0);
if ($t3) { break 1; }
$t4 = $l0 + 20; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l3 = unpack('V', $__astroPHP_M, $t4)[1];
$l2 = $l2;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
C208::f208($l3);
$l3 = ($l3 + 4) & 0xFFFFFFFF;
$l4 = ($l2 + 4294967295) & 0xFFFFFFFF;
$l2 = $l4;
$t5 = $l4;
if ($t5) { continue 1; }
break;
}
} while (false);
C112::f112($l1, 4, 4);
} while (false);
do {
$t6 = $l0 + 64; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = ((unpack('V', $__astroPHP_M, $t6)[1]) === 0);
if ($t7) { break 1; }
C208::f208(($l0 + 64) & 0xFFFFFFFF);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
