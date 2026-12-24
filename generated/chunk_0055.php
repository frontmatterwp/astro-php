<?php
namespace AstroValidation;
function f1907($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
do {
$t1 = $l0 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l3 === 0);
if ($t2) { break 1; }
f1779($l2, 44);
} while (false);
f2309($l1, $l2);
$t3 = $l0 + 4; $t4 = ($l3 + 1) & 0xFFFFFFFF; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
}

function f1908($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f1881($l2, $l1);
$t0 = $l2 + 12; $t1 = 0; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l2; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l2 + 8; $t4 = unpack('V', $__hbM, $t2)[1]; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0 + 4; if ($t5 + 4 > $__hbN) __oob($t5);
$l1 = __mul32((unpack('V', $__hbM, $t5)[1]), 28);
$t6 = $l0; if ($t6 + 4 > $__hbN) __oob($t6);
$l0 = unpack('V', $__hbM, $t6)[1];
do {
while (true) {
$t7 = ($l1 === 0);
if ($t7) { break 2; }
$l1 = ($l1 + 4294967268) & 0xFFFFFFFF;
f1909(($l2 + 8) & 0xFFFFFFFF, $l0);
$l0 = ($l0 + 28) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t8 = $l2 + 8; if ($t8 + 4 > $__hbN) __oob($t8);
f1779(unpack('V', $__hbM, $t8)[1], 93);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f1909($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
do {
$t1 = $l0 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l3 === 0);
if ($t2) { break 1; }
f1779($l2, 44);
} while (false);
f2242($l1, $l2);
$t3 = $l0 + 4; $t4 = ($l3 + 1) & 0xFFFFFFFF; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
}

function f1910($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f1881($l2, $l1);
$t0 = $l2 + 12; $t1 = 0; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l2; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l2 + 8; $t4 = unpack('V', $__hbM, $t2)[1]; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0 + 4; if ($t5 + 4 > $__hbN) __oob($t5);
$l1 = ((unpack('V', $__hbM, $t5)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t6 = $l0; if ($t6 + 4 > $__hbN) __oob($t6);
$l0 = unpack('V', $__hbM, $t6)[1];
do {
while (true) {
$t7 = ($l1 === 0);
if ($t7) { break 2; }
$l1 = ($l1 + 4294967288) & 0xFFFFFFFF;
f1911(($l2 + 8) & 0xFFFFFFFF, $l0);
$l0 = ($l0 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t8 = $l2 + 8; if ($t8 + 4 > $__hbN) __oob($t8);
f1779(unpack('V', $__hbM, $t8)[1], 93);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f1911($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
do {
$t1 = $l0 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l3 === 0);
if ($t2) { break 1; }
f1779($l2, 44);
} while (false);
f2180($l1, $l2);
$t3 = $l0 + 4; $t4 = ($l3 + 1) & 0xFFFFFFFF; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
}

function f1912($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f1881($l2, $l1);
$t0 = $l2 + 12; $t1 = 0; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l2; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l2 + 8; $t4 = unpack('V', $__hbM, $t2)[1]; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0 + 4; if ($t5 + 4 > $__hbN) __oob($t5);
$l1 = __mul32((unpack('V', $__hbM, $t5)[1]), 60);
$t6 = $l0; if ($t6 + 4 > $__hbN) __oob($t6);
$l0 = unpack('V', $__hbM, $t6)[1];
do {
while (true) {
$t7 = ($l1 === 0);
if ($t7) { break 2; }
$l1 = ($l1 + 4294967236) & 0xFFFFFFFF;
f1913(($l2 + 8) & 0xFFFFFFFF, $l0);
$l0 = ($l0 + 60) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t8 = $l2 + 8; if ($t8 + 4 > $__hbN) __oob($t8);
f1779(unpack('V', $__hbM, $t8)[1], 93);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f1913($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
do {
$t1 = $l0 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l3 === 0);
if ($t2) { break 1; }
f1779($l2, 44);
} while (false);
f2297($l1, $l2);
$t3 = $l0 + 4; $t4 = ($l3 + 1) & 0xFFFFFFFF; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
}

function f1914($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f1881($l2, $l1);
$t0 = $l2 + 12; $t1 = 0; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l2; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l2 + 8; $t4 = unpack('V', $__hbM, $t2)[1]; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0 + 4; if ($t5 + 4 > $__hbN) __oob($t5);
$l1 = __mul32((unpack('V', $__hbM, $t5)[1]), 24);
$t6 = $l0; if ($t6 + 4 > $__hbN) __oob($t6);
$l0 = unpack('V', $__hbM, $t6)[1];
do {
while (true) {
$t7 = ($l1 === 0);
if ($t7) { break 2; }
$l1 = ($l1 + 4294967272) & 0xFFFFFFFF;
f1915(($l2 + 8) & 0xFFFFFFFF, $l0);
$l0 = ($l0 + 24) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t8 = $l2 + 8; if ($t8 + 4 > $__hbN) __oob($t8);
f1779(unpack('V', $__hbM, $t8)[1], 93);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f1915($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
do {
$t1 = $l0 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l3 === 0);
if ($t2) { break 1; }
f1779($l2, 44);
} while (false);
f2301($l1, $l2);
$t3 = $l0 + 4; $t4 = ($l3 + 1) & 0xFFFFFFFF; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
}

function f1916($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f1881($l2, $l1);
$t0 = $l2 + 12; $t1 = 0; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l2; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l2 + 8; $t4 = unpack('V', $__hbM, $t2)[1]; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0 + 4; if ($t5 + 4 > $__hbN) __oob($t5);
$l1 = __mul32((unpack('V', $__hbM, $t5)[1]), 24);
$t6 = $l0; if ($t6 + 4 > $__hbN) __oob($t6);
$l0 = unpack('V', $__hbM, $t6)[1];
do {
while (true) {
$t7 = ($l1 === 0);
if ($t7) { break 2; }
$l1 = ($l1 + 4294967272) & 0xFFFFFFFF;
f1917(($l2 + 8) & 0xFFFFFFFF, $l0);
$l0 = ($l0 + 24) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t8 = $l2 + 8; if ($t8 + 4 > $__hbN) __oob($t8);
f1779(unpack('V', $__hbM, $t8)[1], 93);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f1917($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
do {
$t1 = $l0 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l3 === 0);
if ($t2) { break 1; }
f1779($l2, 44);
} while (false);
f2323($l1, $l2);
$t3 = $l0 + 4; $t4 = ($l3 + 1) & 0xFFFFFFFF; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
}

function f1918($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f1881($l2, $l1);
$t0 = $l2 + 12; $t1 = 0; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l2; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l2 + 8; $t4 = unpack('V', $__hbM, $t2)[1]; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0 + 4; if ($t5 + 4 > $__hbN) __oob($t5);
$l1 = __mul32((unpack('V', $__hbM, $t5)[1]), 24);
$t6 = $l0; if ($t6 + 4 > $__hbN) __oob($t6);
$l0 = unpack('V', $__hbM, $t6)[1];
do {
while (true) {
$t7 = ($l1 === 0);
if ($t7) { break 2; }
$l1 = ($l1 + 4294967272) & 0xFFFFFFFF;
f1919(($l2 + 8) & 0xFFFFFFFF, $l0);
$l0 = ($l0 + 24) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t8 = $l2 + 8; if ($t8 + 4 > $__hbN) __oob($t8);
f1779(unpack('V', $__hbM, $t8)[1], 93);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f1919($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
do {
$t1 = $l0 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l3 === 0);
if ($t2) { break 1; }
f1779($l2, 44);
} while (false);
f2322($l1, $l2);
$t3 = $l0 + 4; $t4 = ($l3 + 1) & 0xFFFFFFFF; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
}

function f1920($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f1881($l2, $l1);
$t0 = $l2 + 12; $t1 = 0; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l2; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l2 + 8; $t4 = unpack('V', $__hbM, $t2)[1]; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0 + 4; if ($t5 + 4 > $__hbN) __oob($t5);
$l1 = ((unpack('V', $__hbM, $t5)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t6 = $l0; if ($t6 + 4 > $__hbN) __oob($t6);
$l0 = unpack('V', $__hbM, $t6)[1];
do {
while (true) {
$t7 = ($l1 === 0);
if ($t7) { break 2; }
$l1 = ($l1 + 4294967288) & 0xFFFFFFFF;
f1921(($l2 + 8) & 0xFFFFFFFF, $l0);
$l0 = ($l0 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t8 = $l2 + 8; if ($t8 + 4 > $__hbN) __oob($t8);
f1779(unpack('V', $__hbM, $t8)[1], 93);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f1921($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
do {
$t1 = $l0 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l3 === 0);
if ($t2) { break 1; }
f1779($l2, 44);
} while (false);
f1873($l1, $l2);
$t3 = $l0 + 4; $t4 = ($l3 + 1) & 0xFFFFFFFF; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
}

function f1922($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f1881($l2, $l1);
$t0 = $l2 + 12; $t1 = 0; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l2; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l2 + 8; $t4 = unpack('V', $__hbM, $t2)[1]; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0 + 4; if ($t5 + 4 > $__hbN) __oob($t5);
$l1 = __mul32((unpack('V', $__hbM, $t5)[1]), 20);
$t6 = $l0; if ($t6 + 4 > $__hbN) __oob($t6);
$l0 = unpack('V', $__hbM, $t6)[1];
do {
while (true) {
$t7 = ($l1 === 0);
if ($t7) { break 2; }
$l1 = ($l1 + 4294967276) & 0xFFFFFFFF;
f1923(($l2 + 8) & 0xFFFFFFFF, $l0);
$l0 = ($l0 + 20) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t8 = $l2 + 8; if ($t8 + 4 > $__hbN) __oob($t8);
f1779(unpack('V', $__hbM, $t8)[1], 93);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f1923($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
do {
$t1 = $l0 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l3 === 0);
if ($t2) { break 1; }
f1779($l2, 44);
} while (false);
f2284($l1, $l2);
$t3 = $l0 + 4; $t4 = ($l3 + 1) & 0xFFFFFFFF; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
}

function f1924($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f1881($l2, $l1);
$t0 = $l2 + 12; $t1 = 0; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l2; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l2 + 8; $t4 = unpack('V', $__hbM, $t2)[1]; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0 + 4; if ($t5 + 4 > $__hbN) __oob($t5);
$l1 = ((unpack('V', $__hbM, $t5)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t6 = $l0; if ($t6 + 4 > $__hbN) __oob($t6);
$l0 = unpack('V', $__hbM, $t6)[1];
do {
while (true) {
$t7 = ($l1 === 0);
if ($t7) { break 2; }
$l1 = ($l1 + 4294967288) & 0xFFFFFFFF;
f1925(($l2 + 8) & 0xFFFFFFFF, $l0);
$l0 = ($l0 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t8 = $l2 + 8; if ($t8 + 4 > $__hbN) __oob($t8);
f1779(unpack('V', $__hbM, $t8)[1], 93);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f1925($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
do {
$t1 = $l0 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l3 === 0);
if ($t2) { break 1; }
f1779($l2, 44);
} while (false);
f2218($l1, $l2);
$t3 = $l0 + 4; $t4 = ($l3 + 1) & 0xFFFFFFFF; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
}

function f1926($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f1881($l2, $l1);
$t0 = $l2 + 12; $t1 = 0; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l2; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l2 + 8; $t4 = unpack('V', $__hbM, $t2)[1]; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0 + 4; if ($t5 + 4 > $__hbN) __oob($t5);
$l1 = ((unpack('V', $__hbM, $t5)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t6 = $l0; if ($t6 + 4 > $__hbN) __oob($t6);
$l0 = unpack('V', $__hbM, $t6)[1];
do {
while (true) {
$t7 = ($l1 === 0);
if ($t7) { break 2; }
$l1 = ($l1 + 4294967288) & 0xFFFFFFFF;
f1927(($l2 + 8) & 0xFFFFFFFF, $l0);
$l0 = ($l0 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t8 = $l2 + 8; if ($t8 + 4 > $__hbN) __oob($t8);
f1779(unpack('V', $__hbM, $t8)[1], 93);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f1927($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
do {
$t1 = $l0 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l3 === 0);
if ($t2) { break 1; }
f1779($l2, 44);
} while (false);
f2230($l1, $l2);
$t3 = $l0 + 4; $t4 = ($l3 + 1) & 0xFFFFFFFF; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
}

function f1928($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l2;
do {
do {
do {
do {
do {
$t0 = $l0; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = ord($__hbM[$t0]);
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } elseif ($t1 === 3) { break 4; } else { break 1; }
} while (false);
$t2 = $l2 + 20; $t3 = 1; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l2 + 16; $t5 = 1100303; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l2 + 12; $t7 = 6; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l2 + 8; $t9 = 1100482; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l2 + 4; $t11 = 1; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l2; $t13 = 1100303; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = f1842($l2, ($l2 + 24) & 0xFFFFFFFF);
$l0 = $t14;
$t15 = $l2 + 16; if ($t15 + 8 > $__hbN) __oob($t15);
$t16 = $l2 + 40; $t17 = unpack('P', $__hbM, $t15)[1]; if ($t16 + 8 > $__hbN) __oob($t16);
__st64($__hbM, $t16, $t17);
$t18 = $l2 + 8; if ($t18 + 8 > $__hbN) __oob($t18);
$t19 = $l2 + 32; $t20 = unpack('P', $__hbM, $t18)[1]; if ($t19 + 8 > $__hbN) __oob($t19);
__st64($__hbM, $t19, $t20);
$t21 = $l2; if ($t21 + 8 > $__hbN) __oob($t21);
$t22 = $l2 + 24; $t23 = unpack('P', $__hbM, $t21)[1]; if ($t22 + 8 > $__hbN) __oob($t22);
__st64($__hbM, $t22, $t23);
f1780($l1, ($l2 + 24) & 0xFFFFFFFF, $l0);
break 4;
} while (false);
$t24 = $l2 + 20; $t25 = 1; if ($t24 + 4 > $__hbN) __oob($t24);
$__hbM[$t24] = chr($t25 & 255); $__hbM[$t24 + 1] = chr(($t25 >> 8) & 255); $__hbM[$t24 + 2] = chr(($t25 >> 16) & 255); $__hbM[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l2 + 16; $t27 = 1100303; if ($t26 + 4 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255); $__hbM[$t26 + 1] = chr(($t27 >> 8) & 255); $__hbM[$t26 + 2] = chr(($t27 >> 16) & 255); $__hbM[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l2 + 12; $t29 = 6; if ($t28 + 4 > $__hbN) __oob($t28);
$__hbM[$t28] = chr($t29 & 255); $__hbM[$t28 + 1] = chr(($t29 >> 8) & 255); $__hbM[$t28 + 2] = chr(($t29 >> 16) & 255); $__hbM[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l2 + 8; $t31 = 1100488; if ($t30 + 4 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255); $__hbM[$t30 + 1] = chr(($t31 >> 8) & 255); $__hbM[$t30 + 2] = chr(($t31 >> 16) & 255); $__hbM[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l2 + 4; $t33 = 1; if ($t32 + 4 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255); $__hbM[$t32 + 1] = chr(($t33 >> 8) & 255); $__hbM[$t32 + 2] = chr(($t33 >> 16) & 255); $__hbM[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l2; $t35 = 1100303; if ($t34 + 4 > $__hbN) __oob($t34);
$__hbM[$t34] = chr($t35 & 255); $__hbM[$t34 + 1] = chr(($t35 >> 8) & 255); $__hbM[$t34 + 2] = chr(($t35 >> 16) & 255); $__hbM[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = f1842($l2, ($l2 + 24) & 0xFFFFFFFF);
$l0 = $t36;
$t37 = $l2 + 16; if ($t37 + 8 > $__hbN) __oob($t37);
$t38 = $l2 + 40; $t39 = unpack('P', $__hbM, $t37)[1]; if ($t38 + 8 > $__hbN) __oob($t38);
__st64($__hbM, $t38, $t39);
$t40 = $l2 + 8; if ($t40 + 8 > $__hbN) __oob($t40);
$t41 = $l2 + 32; $t42 = unpack('P', $__hbM, $t40)[1]; if ($t41 + 8 > $__hbN) __oob($t41);
__st64($__hbM, $t41, $t42);
$t43 = $l2; if ($t43 + 8 > $__hbN) __oob($t43);
$t44 = $l2 + 24; $t45 = unpack('P', $__hbM, $t43)[1]; if ($t44 + 8 > $__hbN) __oob($t44);
__st64($__hbM, $t44, $t45);
f1780($l1, ($l2 + 24) & 0xFFFFFFFF, $l0);
break 3;
} while (false);
f2957(1100494, 143, 1100568);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t46 = $l2 + 20; $t47 = 1; if ($t46 + 4 > $__hbN) __oob($t46);
$__hbM[$t46] = chr($t47 & 255); $__hbM[$t46 + 1] = chr(($t47 >> 8) & 255); $__hbM[$t46 + 2] = chr(($t47 >> 16) & 255); $__hbM[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l2 + 16; $t49 = 1100303; if ($t48 + 4 > $__hbN) __oob($t48);
$__hbM[$t48] = chr($t49 & 255); $__hbM[$t48 + 1] = chr(($t49 >> 8) & 255); $__hbM[$t48 + 2] = chr(($t49 >> 16) & 255); $__hbM[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l2 + 12; $t51 = 8; if ($t50 + 4 > $__hbN) __oob($t50);
$__hbM[$t50] = chr($t51 & 255); $__hbM[$t50 + 1] = chr(($t51 >> 8) & 255); $__hbM[$t50 + 2] = chr(($t51 >> 16) & 255); $__hbM[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l2 + 8; $t53 = 1100584; if ($t52 + 4 > $__hbN) __oob($t52);
$__hbM[$t52] = chr($t53 & 255); $__hbM[$t52 + 1] = chr(($t53 >> 8) & 255); $__hbM[$t52 + 2] = chr(($t53 >> 16) & 255); $__hbM[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l2 + 4; $t55 = 1; if ($t54 + 4 > $__hbN) __oob($t54);
$__hbM[$t54] = chr($t55 & 255); $__hbM[$t54 + 1] = chr(($t55 >> 8) & 255); $__hbM[$t54 + 2] = chr(($t55 >> 16) & 255); $__hbM[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l2; $t57 = 1100303; if ($t56 + 4 > $__hbN) __oob($t56);
$__hbM[$t56] = chr($t57 & 255); $__hbM[$t56 + 1] = chr(($t57 >> 8) & 255); $__hbM[$t56 + 2] = chr(($t57 >> 16) & 255); $__hbM[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = f1842($l2, ($l2 + 24) & 0xFFFFFFFF);
$l0 = $t58;
$t59 = $l2 + 16; if ($t59 + 8 > $__hbN) __oob($t59);
$t60 = $l2 + 40; $t61 = unpack('P', $__hbM, $t59)[1]; if ($t60 + 8 > $__hbN) __oob($t60);
__st64($__hbM, $t60, $t61);
$t62 = $l2 + 8; if ($t62 + 8 > $__hbN) __oob($t62);
$t63 = $l2 + 32; $t64 = unpack('P', $__hbM, $t62)[1]; if ($t63 + 8 > $__hbN) __oob($t63);
__st64($__hbM, $t63, $t64);
$t65 = $l2; if ($t65 + 8 > $__hbN) __oob($t65);
$t66 = $l2 + 24; $t67 = unpack('P', $__hbM, $t65)[1]; if ($t66 + 8 > $__hbN) __oob($t66);
__st64($__hbM, $t66, $t67);
f1780($l1, ($l2 + 24) & 0xFFFFFFFF, $l0);
} while (false);
$__hbG0 = ($l2 + 48) & 0xFFFFFFFF;
}

function f1929($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f1776($l2, $l1);
$t0 = $l2 + 12; $t1 = 0; if ($t0 + 1 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255);
$t2 = $l2; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l2 + 8; $t4 = unpack('V', $__hbM, $t2)[1]; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
f1793(($l2 + 8) & 0xFFFFFFFF, 1100194, 4, 1100608);
f1930(($l2 + 8) & 0xFFFFFFFF, 1100616, 4, ($l0 + 8) & 0xFFFFFFFF);
f1931(($l2 + 8) & 0xFFFFFFFF, 1100384, 4, ($l0 + 16) & 0xFFFFFFFF);
$t5 = $l0; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l0 + 4; if ($t6 + 4 > $__hbN) __oob($t6);
f1786(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__hbM, $t5)[1], unpack('V', $__hbM, $t6)[1]);
$t7 = $l2 + 8; if ($t7 + 4 > $__hbN) __oob($t7);
f1779(unpack('V', $__hbM, $t7)[1], 125);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f1930($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l4 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l5 = unpack('V', $__hbM, $t0)[1];
do {
do {
$t1 = $l0 + 4; if ($t1 + 1 > $__hbN) __oob($t1);
$t2 = ((ord($__hbM[$t1])) === 0);
if ($t2) { break 1; }
f1779($l5, 44);
break 2;
} while (false);
$t3 = $l0 + 4; $t4 = 1; if ($t3 + 1 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255);
} while (false);
$t5 = $l4 + 20; $t6 = 2; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l4 + 16; $t8 = 1105436; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l4 + 12; $t10 = $l2; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l4 + 8; $t12 = $l1; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l4 + 4; $t14 = 1; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l4; $t16 = 1100303; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = f1842($l4, ($l4 + 24) & 0xFFFFFFFF);
$l0 = $t17;
$t18 = $l4 + 16; if ($t18 + 8 > $__hbN) __oob($t18);
$t19 = $l4 + 40; $t20 = unpack('P', $__hbM, $t18)[1]; if ($t19 + 8 > $__hbN) __oob($t19);
__st64($__hbM, $t19, $t20);
$t21 = $l4 + 8; if ($t21 + 8 > $__hbN) __oob($t21);
$t22 = $l4 + 32; $t23 = unpack('P', $__hbM, $t21)[1]; if ($t22 + 8 > $__hbN) __oob($t22);
__st64($__hbM, $t22, $t23);
$t24 = $l4; if ($t24 + 8 > $__hbN) __oob($t24);
$t25 = $l4 + 24; $t26 = unpack('P', $__hbM, $t24)[1]; if ($t25 + 8 > $__hbN) __oob($t25);
__st64($__hbM, $t25, $t26);
f1780($l5, ($l4 + 24) & 0xFFFFFFFF, $l0);
f1846($l3, $l5);
$__hbG0 = ($l4 + 48) & 0xFFFFFFFF;
}

function f1931($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l4 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l5 = unpack('V', $__hbM, $t0)[1];
do {
do {
$t1 = $l0 + 4; if ($t1 + 1 > $__hbN) __oob($t1);
$t2 = ((ord($__hbM[$t1])) === 0);
if ($t2) { break 1; }
f1779($l5, 44);
break 2;
} while (false);
$t3 = $l0 + 4; $t4 = 1; if ($t3 + 1 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255);
} while (false);
$t5 = $l4 + 20; $t6 = 2; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l4 + 16; $t8 = 1105436; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l4 + 12; $t10 = $l2; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l4 + 8; $t12 = $l1; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l4 + 4; $t14 = 1; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l4; $t16 = 1100303; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = f1842($l4, ($l4 + 24) & 0xFFFFFFFF);
$l0 = $t17;
$t18 = $l4 + 16; if ($t18 + 8 > $__hbN) __oob($t18);
$t19 = $l4 + 40; $t20 = unpack('P', $__hbM, $t18)[1]; if ($t19 + 8 > $__hbN) __oob($t19);
__st64($__hbM, $t19, $t20);
$t21 = $l4 + 8; if ($t21 + 8 > $__hbN) __oob($t21);
$t22 = $l4 + 32; $t23 = unpack('P', $__hbM, $t21)[1]; if ($t22 + 8 > $__hbN) __oob($t22);
__st64($__hbM, $t22, $t23);
$t24 = $l4; if ($t24 + 8 > $__hbN) __oob($t24);
$t25 = $l4 + 24; $t26 = unpack('P', $__hbM, $t24)[1]; if ($t25 + 8 > $__hbN) __oob($t25);
__st64($__hbM, $t25, $t26);
f1780($l5, ($l4 + 24) & 0xFFFFFFFF, $l0);
f1865($l3, $l5);
$__hbG0 = ($l4 + 48) & 0xFFFFFFFF;
}

function f1932($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f1776($l2, $l1);
$t0 = $l2 + 12; $t1 = 0; if ($t0 + 1 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255);
$t2 = $l2; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l2 + 8; $t4 = unpack('V', $__hbM, $t2)[1]; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
f1793(($l2 + 8) & 0xFFFFFFFF, 1100194, 4, 1100632);
f1933(($l2 + 8) & 0xFFFFFFFF, 1100218, 4, ($l0 + 8) & 0xFFFFFFFF);
f1789(($l2 + 8) & 0xFFFFFFFF, 1100616, 4, ($l0 + 16) & 0xFFFFFFFF);
f1789(($l2 + 8) & 0xFFFFFFFF, 1100640, 6, ($l0 + 24) & 0xFFFFFFFF);
f1931(($l2 + 8) & 0xFFFFFFFF, 1100384, 4, ($l0 + 32) & 0xFFFFFFFF);
$t5 = $l0; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l0 + 4; if ($t6 + 4 > $__hbN) __oob($t6);
f1786(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__hbM, $t5)[1], unpack('V', $__hbM, $t6)[1]);
$t7 = $l2 + 8; if ($t7 + 4 > $__hbN) __oob($t7);
f1779(unpack('V', $__hbM, $t7)[1], 125);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f1933($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l4 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l5 = unpack('V', $__hbM, $t0)[1];
do {
do {
$t1 = $l0 + 4; if ($t1 + 1 > $__hbN) __oob($t1);
$t2 = ((ord($__hbM[$t1])) === 0);
if ($t2) { break 1; }
f1779($l5, 44);
break 2;
} while (false);
$t3 = $l0 + 4; $t4 = 1; if ($t3 + 1 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255);
} while (false);
$t5 = $l4 + 20; $t6 = 2; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l4 + 16; $t8 = 1105436; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l4 + 12; $t10 = $l2; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l4 + 8; $t12 = $l1; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l4 + 4; $t14 = 1; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l4; $t16 = 1100303; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = f1842($l4, ($l4 + 24) & 0xFFFFFFFF);
$l0 = $t17;
$t18 = $l4 + 16; if ($t18 + 8 > $__hbN) __oob($t18);
$t19 = $l4 + 40; $t20 = unpack('P', $__hbM, $t18)[1]; if ($t19 + 8 > $__hbN) __oob($t19);
__st64($__hbM, $t19, $t20);
$t21 = $l4 + 8; if ($t21 + 8 > $__hbN) __oob($t21);
$t22 = $l4 + 32; $t23 = unpack('P', $__hbM, $t21)[1]; if ($t22 + 8 > $__hbN) __oob($t22);
__st64($__hbM, $t22, $t23);
$t24 = $l4; if ($t24 + 8 > $__hbN) __oob($t24);
$t25 = $l4 + 24; $t26 = unpack('P', $__hbM, $t24)[1]; if ($t25 + 8 > $__hbN) __oob($t25);
__st64($__hbM, $t25, $t26);
f1780($l5, ($l4 + 24) & 0xFFFFFFFF, $l0);
f1856($l3, $l5);
$__hbG0 = ($l4 + 48) & 0xFFFFFFFF;
}

function f1934($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
f2102(unpack('V', $__hbM, $t0)[1], $l1);
}

function f1935($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
f2104(unpack('V', $__hbM, $t0)[1], $l1);
}

function f1936($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
f2106(unpack('V', $__hbM, $t0)[1], $l1);
}

function f1937($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
f2111(unpack('V', $__hbM, $t0)[1], $l1);
}

function f1938($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
f2113(unpack('V', $__hbM, $t0)[1], $l1);
}

function f1939($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
f1877(unpack('V', $__hbM, $t0)[1], $l1);
}

function f1940($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
f2432(unpack('V', $__hbM, $t0)[1], $l1);
}

function f1941($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
f2341(unpack('V', $__hbM, $t0)[1], $l1);
}

function f1942($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
f2411(unpack('V', $__hbM, $t0)[1], $l1);
}

function f1943($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
f2392(unpack('V', $__hbM, $t0)[1], $l1);
}

function f1944($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
f1807(unpack('V', $__hbM, $t0)[1], $l1);
}

function f1945($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
f2372(unpack('V', $__hbM, $t0)[1], $l1);
}

function f1946($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
f2345(unpack('V', $__hbM, $t0)[1], $l1);
}

function f1947($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
f2083(unpack('V', $__hbM, $t0)[1], $l1);
}

function f1948($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
f2412(unpack('V', $__hbM, $t0)[1], $l1);
}

function f1949($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
f2388(unpack('V', $__hbM, $t0)[1], $l1);
}

function f1950($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
f2394(unpack('V', $__hbM, $t0)[1], $l1);
}

function f1951($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
f2379(unpack('V', $__hbM, $t0)[1], $l1);
}

function f1952($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
f2389(unpack('V', $__hbM, $t0)[1], $l1);
}

function f1953($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
f2088(unpack('V', $__hbM, $t0)[1], $l1);
}

function f1954($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
f2417(unpack('V', $__hbM, $t0)[1], $l1);
}

function f1955($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
f2073(unpack('V', $__hbM, $t0)[1], $l1);
}

function f1956($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
f2009(unpack('V', $__hbM, $t0)[1], $l1);
}

function f1957($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
f2404(unpack('V', $__hbM, $t0)[1], $l1);
}

function f1958($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
f2374(unpack('V', $__hbM, $t0)[1], $l1);
}

function f1959($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
f2422(unpack('V', $__hbM, $t0)[1], $l1);
}

function f1960($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
f2407(unpack('V', $__hbM, $t0)[1], $l1);
}

function f1961($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
f2425(unpack('V', $__hbM, $t0)[1], $l1);
}

function f1962($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
f2393(unpack('V', $__hbM, $t0)[1], $l1);
}

function f1963($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
f2400(unpack('V', $__hbM, $t0)[1], $l1);
}

function f1964($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
f2086(unpack('V', $__hbM, $t0)[1], $l1);
}

function f1965($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
f2410(unpack('V', $__hbM, $t0)[1], $l1);
}

function f1966($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
f2195(unpack('V', $__hbM, $t0)[1], $l1);
}

function f1967($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
f2201(unpack('V', $__hbM, $t0)[1], $l1);
}

function f1968($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
f2275(unpack('V', $__hbM, $t0)[1], $l1);
}

function f1969($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
f2276(unpack('V', $__hbM, $t0)[1], $l1);
}

function f1970($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
f2277(unpack('V', $__hbM, $t0)[1], $l1);
}

function f1971($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
f2283(unpack('V', $__hbM, $t0)[1], $l1);
}

function f1972($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
f2287(unpack('V', $__hbM, $t0)[1], $l1);
}

function f1973($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
f2100(unpack('V', $__hbM, $t0)[1], $l1);
}

function f1974($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
f2423(unpack('V', $__hbM, $t0)[1], $l1);
}

function f1975($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
f2421(unpack('V', $__hbM, $t0)[1], $l1);
}

function f1976($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
f2420(unpack('V', $__hbM, $t0)[1], $l1);
}

function f1977($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f1776($l2, $l1);
$t0 = $l2 + 12; $t1 = 0; if ($t0 + 1 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255);
$t2 = $l2; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l2 + 8; $t4 = unpack('V', $__hbM, $t2)[1]; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
f1793(($l2 + 8) & 0xFFFFFFFF, 1100194, 4, 1100660);
f1978(($l2 + 8) & 0xFFFFFFFF, 1100668, 4, ($l0 + 8) & 0xFFFFFFFF);
f1930(($l2 + 8) & 0xFFFFFFFF, 1100672, 5, ($l0 + 16) & 0xFFFFFFFF);
f1931(($l2 + 8) & 0xFFFFFFFF, 1100384, 4, ($l0 + 24) & 0xFFFFFFFF);
$t5 = $l0; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l0 + 4; if ($t6 + 4 > $__hbN) __oob($t6);
f1786(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__hbM, $t5)[1], unpack('V', $__hbM, $t6)[1]);
$t7 = $l2 + 8; if ($t7 + 4 > $__hbN) __oob($t7);
f1779(unpack('V', $__hbM, $t7)[1], 125);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f1978($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l4 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l5 = unpack('V', $__hbM, $t0)[1];
do {
do {
$t1 = $l0 + 4; if ($t1 + 1 > $__hbN) __oob($t1);
$t2 = ((ord($__hbM[$t1])) === 0);
if ($t2) { break 1; }
f1779($l5, 44);
break 2;
} while (false);
$t3 = $l0 + 4; $t4 = 1; if ($t3 + 1 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255);
} while (false);
$t5 = $l4 + 20; $t6 = 2; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l4 + 16; $t8 = 1105436; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l4 + 12; $t10 = $l2; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l4 + 8; $t12 = $l1; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l4 + 4; $t14 = 1; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l4; $t16 = 1100303; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = f1842($l4, ($l4 + 24) & 0xFFFFFFFF);
$l0 = $t17;
$t18 = $l4 + 16; if ($t18 + 8 > $__hbN) __oob($t18);
$t19 = $l4 + 40; $t20 = unpack('P', $__hbM, $t18)[1]; if ($t19 + 8 > $__hbN) __oob($t19);
__st64($__hbM, $t19, $t20);
$t21 = $l4 + 8; if ($t21 + 8 > $__hbN) __oob($t21);
$t22 = $l4 + 32; $t23 = unpack('P', $__hbM, $t21)[1]; if ($t22 + 8 > $__hbN) __oob($t22);
__st64($__hbM, $t22, $t23);
$t24 = $l4; if ($t24 + 8 > $__hbN) __oob($t24);
$t25 = $l4 + 24; $t26 = unpack('P', $__hbM, $t24)[1]; if ($t25 + 8 > $__hbN) __oob($t25);
__st64($__hbM, $t25, $t26);
f1780($l5, ($l4 + 24) & 0xFFFFFFFF, $l0);
f1979($l3, $l5);
$__hbG0 = ($l4 + 48) & 0xFFFFFFFF;
}

function f1979($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l2 = ($l0 + 4) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = $l0; if ($t0 + 1 > $__hbN) __oob($t0);
$l0 = ord($__hbM[$t0]);
$t1 = $l0;
if ($t1 === 0) { break 4; } elseif ($t1 === 1) { break 5; } elseif ($t1 === 2) { break 6; } elseif ($t1 === 3) { break 7; } elseif ($t1 === 4) { break 8; } elseif ($t1 === 5) { break 2; } elseif ($t1 === 6) { break 2; } elseif ($t1 === 7) { break 2; } elseif ($t1 === 8) { break 12; } elseif ($t1 === 9) { break 13; } elseif ($t1 === 10) { break 2; } elseif ($t1 === 11) { break 2; } elseif ($t1 === 12) { break 2; } elseif ($t1 === 13) { break 2; } elseif ($t1 === 14) { break 2; } elseif ($t1 === 15) { break 2; } elseif ($t1 === 16) { break 3; } else { break 1; }
} while (false);
$t2 = ($l0 + 4294967248) & 0xFFFFFFFF;
if ($t2 === 0) { break 8; } elseif ($t2 === 1) { break 9; } elseif ($t2 === 2) { break 10; } else { break 8; }
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f1942($l2, $l1);
return;
} while (false);
f1944($l2, $l1);
return;
} while (false);
f1968($l2, $l1);
return;
} while (false);
f1969($l2, $l1);
return;
} while (false);
f1971($l2, $l1);
return;
} while (false);
f1970($l2, $l1);
return;
} while (false);
f1974($l2, $l1);
return;
} while (false);
f1975($l2, $l1);
return;
} while (false);
f1976($l2, $l1);
return;
} while (false);
f1980($l2, $l1);
return;
} while (false);
f1981($l2, $l1);
}

function f1980($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
f2416(unpack('V', $__hbM, $t0)[1], $l1);
}

function f1981($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
f2419(unpack('V', $__hbM, $t0)[1], $l1);
}

function f1982($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f1776($l2, $l1);
$t0 = $l2 + 12; $t1 = 0; if ($t0 + 1 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255);
$t2 = $l2; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l2 + 8; $t4 = unpack('V', $__hbM, $t2)[1]; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
f1793(($l2 + 8) & 0xFFFFFFFF, 1100194, 4, 1100692);
f1790(($l2 + 8) & 0xFFFFFFFF, 1100700, 5, ($l0 + 40) & 0xFFFFFFFF);
f1978(($l2 + 8) & 0xFFFFFFFF, 1100668, 4, ($l0 + 8) & 0xFFFFFFFF);
f1930(($l2 + 8) & 0xFFFFFFFF, 1100672, 5, ($l0 + 16) & 0xFFFFFFFF);
f1931(($l2 + 8) & 0xFFFFFFFF, 1100384, 4, ($l0 + 24) & 0xFFFFFFFF);
$t5 = $l0; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l0 + 4; if ($t6 + 4 > $__hbN) __oob($t6);
f1786(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__hbM, $t5)[1], unpack('V', $__hbM, $t6)[1]);
$t7 = $l2 + 8; if ($t7 + 4 > $__hbN) __oob($t7);
f1779(unpack('V', $__hbM, $t7)[1], 125);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f1983($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f1776($l2, $l1);
$t0 = $l2 + 12; $t1 = 0; if ($t0 + 1 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255);
$t2 = $l2; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l2 + 8; $t4 = unpack('V', $__hbM, $t2)[1]; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
f1793(($l2 + 8) & 0xFFFFFFFF, 1100194, 4, 1100724);
f1984(($l2 + 8) & 0xFFFFFFFF, 1100732, 5, ($l0 + 8) & 0xFFFFFFFF);
$t5 = $l0; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l0 + 4; if ($t6 + 4 > $__hbN) __oob($t6);
f1786(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__hbM, $t5)[1], unpack('V', $__hbM, $t6)[1]);
$t7 = $l2 + 8; if ($t7 + 4 > $__hbN) __oob($t7);
f1779(unpack('V', $__hbM, $t7)[1], 125);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f1984($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l4 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l5 = unpack('V', $__hbM, $t0)[1];
do {
do {
$t1 = $l0 + 4; if ($t1 + 1 > $__hbN) __oob($t1);
$t2 = ((ord($__hbM[$t1])) === 0);
if ($t2) { break 1; }
f1779($l5, 44);
break 2;
} while (false);
$t3 = $l0 + 4; $t4 = 1; if ($t3 + 1 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255);
} while (false);
$t5 = $l4 + 20; $t6 = 2; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l4 + 16; $t8 = 1105436; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l4 + 12; $t10 = $l2; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l4 + 8; $t12 = $l1; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l4 + 4; $t14 = 1; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l4; $t16 = 1100303; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = f1842($l4, ($l4 + 24) & 0xFFFFFFFF);
$l0 = $t17;
$t18 = $l4 + 16; if ($t18 + 8 > $__hbN) __oob($t18);
$t19 = $l4 + 40; $t20 = unpack('P', $__hbM, $t18)[1]; if ($t19 + 8 > $__hbN) __oob($t19);
__st64($__hbM, $t19, $t20);
$t21 = $l4 + 8; if ($t21 + 8 > $__hbN) __oob($t21);
$t22 = $l4 + 32; $t23 = unpack('P', $__hbM, $t21)[1]; if ($t22 + 8 > $__hbN) __oob($t22);
__st64($__hbM, $t22, $t23);
$t24 = $l4; if ($t24 + 8 > $__hbN) __oob($t24);
$t25 = $l4 + 24; $t26 = unpack('P', $__hbM, $t24)[1]; if ($t25 + 8 > $__hbN) __oob($t25);
__st64($__hbM, $t25, $t26);
f1780($l5, ($l4 + 24) & 0xFFFFFFFF, $l0);
f1855($l3, $l5);
$__hbG0 = ($l4 + 48) & 0xFFFFFFFF;
}

function f1985($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f1776($l2, $l1);
$t0 = $l2 + 12; $t1 = 0; if ($t0 + 1 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255);
$t2 = $l2; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l2 + 8; $t4 = unpack('V', $__hbM, $t2)[1]; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
f1793(($l2 + 8) & 0xFFFFFFFF, 1100194, 4, 1100752);
f1984(($l2 + 8) & 0xFFFFFFFF, 1100732, 5, ($l0 + 8) & 0xFFFFFFFF);
$t5 = $l0; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l0 + 4; if ($t6 + 4 > $__hbN) __oob($t6);
f1786(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__hbM, $t5)[1], unpack('V', $__hbM, $t6)[1]);
$t7 = $l2 + 8; if ($t7 + 4 > $__hbN) __oob($t7);
f1779(unpack('V', $__hbM, $t7)[1], 125);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f1986($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f1776($l2, $l1);
$t0 = $l2 + 12; $t1 = 0; if ($t0 + 1 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255);
$t2 = $l2; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l2 + 8; $t4 = unpack('V', $__hbM, $t2)[1]; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
f1793(($l2 + 8) & 0xFFFFFFFF, 1100194, 4, 1100776);
f1789(($l2 + 8) & 0xFFFFFFFF, 1100784, 8, ($l0 + 8) & 0xFFFFFFFF);
$t5 = $l0; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l0 + 4; if ($t6 + 4 > $__hbN) __oob($t6);
f1786(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__hbM, $t5)[1], unpack('V', $__hbM, $t6)[1]);
$t7 = $l2 + 8; if ($t7 + 4 > $__hbN) __oob($t7);
f1779(unpack('V', $__hbM, $t7)[1], 125);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f1987($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f1776($l2, $l1);
$t0 = $l2 + 12; $t1 = 0; if ($t0 + 1 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255);
$t2 = $l2; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l2 + 8; $t4 = unpack('V', $__hbM, $t2)[1]; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
f1793(($l2 + 8) & 0xFFFFFFFF, 1100194, 4, 1100808);
f1930(($l2 + 8) & 0xFFFFFFFF, 1100816, 6, ($l0 + 8) & 0xFFFFFFFF);
f1931(($l2 + 8) & 0xFFFFFFFF, 1100384, 4, ($l0 + 16) & 0xFFFFFFFF);
$t5 = $l0; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l0 + 4; if ($t6 + 4 > $__hbN) __oob($t6);
f1786(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__hbM, $t5)[1], unpack('V', $__hbM, $t6)[1]);
$t7 = $l2 + 8; if ($t7 + 4 > $__hbN) __oob($t7);
f1779(unpack('V', $__hbM, $t7)[1], 125);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f1988($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l4 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l5 = unpack('V', $__hbM, $t0)[1];
do {
do {
$t1 = $l0 + 4; if ($t1 + 1 > $__hbN) __oob($t1);
$t2 = ((ord($__hbM[$t1])) === 0);
if ($t2) { break 1; }
f1779($l5, 44);
break 2;
} while (false);
$t3 = $l0 + 4; $t4 = 1; if ($t3 + 1 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255);
} while (false);
$t5 = $l4 + 20; $t6 = 2; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l4 + 16; $t8 = 1105436; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l4 + 12; $t10 = $l2; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l4 + 8; $t12 = $l1; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l4 + 4; $t14 = 1; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l4; $t16 = 1100303; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = f1842($l4, ($l4 + 24) & 0xFFFFFFFF);
$l0 = $t17;
$t18 = $l4 + 16; if ($t18 + 8 > $__hbN) __oob($t18);
$t19 = $l4 + 40; $t20 = unpack('P', $__hbM, $t18)[1]; if ($t19 + 8 > $__hbN) __oob($t19);
__st64($__hbM, $t19, $t20);
$t21 = $l4 + 8; if ($t21 + 8 > $__hbN) __oob($t21);
$t22 = $l4 + 32; $t23 = unpack('P', $__hbM, $t21)[1]; if ($t22 + 8 > $__hbN) __oob($t22);
__st64($__hbM, $t22, $t23);
$t24 = $l4; if ($t24 + 8 > $__hbN) __oob($t24);
$t25 = $l4 + 24; $t26 = unpack('P', $__hbM, $t24)[1]; if ($t25 + 8 > $__hbN) __oob($t25);
__st64($__hbM, $t25, $t26);
f1780($l5, ($l4 + 24) & 0xFFFFFFFF, $l0);
f1995($l3, $l5);
$__hbG0 = ($l4 + 48) & 0xFFFFFFFF;
}

function f1989($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l4 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l5 = unpack('V', $__hbM, $t0)[1];
do {
do {
$t1 = $l0 + 4; if ($t1 + 1 > $__hbN) __oob($t1);
$t2 = ((ord($__hbM[$t1])) === 0);
if ($t2) { break 1; }
f1779($l5, 44);
break 2;
} while (false);
$t3 = $l0 + 4; $t4 = 1; if ($t3 + 1 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255);
} while (false);
$t5 = $l4 + 20; $t6 = 2; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l4 + 16; $t8 = 1105436; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l4 + 12; $t10 = $l2; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l4 + 8; $t12 = $l1; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l4 + 4; $t14 = 1; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l4; $t16 = 1100303; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = f1842($l4, ($l4 + 24) & 0xFFFFFFFF);
$l0 = $t17;
$t18 = $l4 + 16; if ($t18 + 8 > $__hbN) __oob($t18);
$t19 = $l4 + 40; $t20 = unpack('P', $__hbM, $t18)[1]; if ($t19 + 8 > $__hbN) __oob($t19);
__st64($__hbM, $t19, $t20);
$t21 = $l4 + 8; if ($t21 + 8 > $__hbN) __oob($t21);
$t22 = $l4 + 32; $t23 = unpack('P', $__hbM, $t21)[1]; if ($t22 + 8 > $__hbN) __oob($t22);
__st64($__hbM, $t22, $t23);
$t24 = $l4; if ($t24 + 8 > $__hbN) __oob($t24);
$t25 = $l4 + 24; $t26 = unpack('P', $__hbM, $t24)[1]; if ($t25 + 8 > $__hbN) __oob($t25);
__st64($__hbM, $t25, $t26);
f1780($l5, ($l4 + 24) & 0xFFFFFFFF, $l0);
f2000($l3, $l5);
$__hbG0 = ($l4 + 48) & 0xFFFFFFFF;
}

function f1990($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f1776($l2, $l1);
$t0 = $l2 + 12; $t1 = 0; if ($t0 + 1 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255);
$t2 = $l2; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l2 + 8; $t4 = unpack('V', $__hbM, $t2)[1]; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
f1988(($l2 + 8) & 0xFFFFFFFF, 1100194, 4, ($l0 + 40) & 0xFFFFFFFF);
f1991(($l2 + 8) & 0xFFFFFFFF, 1100324, 10, ($l0 + 8) & 0xFFFFFFFF);
f1992(($l2 + 8) & 0xFFFFFFFF, 1100822, 3, ($l0 + 24) & 0xFFFFFFFF);
f1993(($l2 + 8) & 0xFFFFFFFF, 1100825, 5, ($l0 + 32) & 0xFFFFFFFF);
f1989(($l2 + 8) & 0xFFFFFFFF, 1100460, 4, ($l0 + 41) & 0xFFFFFFFF);
f1790(($l2 + 8) & 0xFFFFFFFF, 1100830, 8, ($l0 + 42) & 0xFFFFFFFF);
f1790(($l2 + 8) & 0xFFFFFFFF, 1100838, 6, ($l0 + 43) & 0xFFFFFFFF);
f1790(($l2 + 8) & 0xFFFFFFFF, 1100844, 8, ($l0 + 44) & 0xFFFFFFFF);
f1790(($l2 + 8) & 0xFFFFFFFF, 1100334, 8, ($l0 + 45) & 0xFFFFFFFF);
f1994(($l2 + 8) & 0xFFFFFFFF, 1100852, 13, ($l0 + 46) & 0xFFFFFFFF);
$t5 = $l0; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l0 + 4; if ($t6 + 4 > $__hbN) __oob($t6);
f1786(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__hbM, $t5)[1], unpack('V', $__hbM, $t6)[1]);
$t7 = $l2 + 8; if ($t7 + 4 > $__hbN) __oob($t7);
f1779(unpack('V', $__hbM, $t7)[1], 125);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f1991($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l4 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l5 = unpack('V', $__hbM, $t0)[1];
do {
do {
$t1 = $l0 + 4; if ($t1 + 1 > $__hbN) __oob($t1);
$t2 = ((ord($__hbM[$t1])) === 0);
if ($t2) { break 1; }
f1779($l5, 44);
break 2;
} while (false);
$t3 = $l0 + 4; $t4 = 1; if ($t3 + 1 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255);
} while (false);
$t5 = $l4 + 20; $t6 = 2; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l4 + 16; $t8 = 1105436; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l4 + 12; $t10 = $l2; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l4 + 8; $t12 = $l1; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l4 + 4; $t14 = 1; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l4; $t16 = 1100303; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = f1842($l4, ($l4 + 24) & 0xFFFFFFFF);
$l0 = $t17;
$t18 = $l4 + 16; if ($t18 + 8 > $__hbN) __oob($t18);
$t19 = $l4 + 40; $t20 = unpack('P', $__hbM, $t18)[1]; if ($t19 + 8 > $__hbN) __oob($t19);
__st64($__hbM, $t19, $t20);
$t21 = $l4 + 8; if ($t21 + 8 > $__hbN) __oob($t21);
$t22 = $l4 + 32; $t23 = unpack('P', $__hbM, $t21)[1]; if ($t22 + 8 > $__hbN) __oob($t22);
__st64($__hbM, $t22, $t23);
$t24 = $l4; if ($t24 + 8 > $__hbN) __oob($t24);
$t25 = $l4 + 24; $t26 = unpack('P', $__hbM, $t24)[1]; if ($t25 + 8 > $__hbN) __oob($t25);
__st64($__hbM, $t25, $t26);
f1780($l5, ($l4 + 24) & 0xFFFFFFFF, $l0);
f2468($l3, $l5);
$__hbG0 = ($l4 + 48) & 0xFFFFFFFF;
}

function f1992($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l4 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l5 = unpack('V', $__hbM, $t0)[1];
do {
do {
$t1 = $l0 + 4; if ($t1 + 1 > $__hbN) __oob($t1);
$t2 = ((ord($__hbM[$t1])) === 0);
if ($t2) { break 1; }
f1779($l5, 44);
break 2;
} while (false);
$t3 = $l0 + 4; $t4 = 1; if ($t3 + 1 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255);
} while (false);
$t5 = $l4 + 20; $t6 = 2; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l4 + 16; $t8 = 1105436; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l4 + 12; $t10 = $l2; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l4 + 8; $t12 = $l1; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l4 + 4; $t14 = 1; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l4; $t16 = 1100303; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = f1842($l4, ($l4 + 24) & 0xFFFFFFFF);
$l0 = $t17;
$t18 = $l4 + 16; if ($t18 + 8 > $__hbN) __oob($t18);
$t19 = $l4 + 40; $t20 = unpack('P', $__hbM, $t18)[1]; if ($t19 + 8 > $__hbN) __oob($t19);
__st64($__hbM, $t19, $t20);
$t21 = $l4 + 8; if ($t21 + 8 > $__hbN) __oob($t21);
$t22 = $l4 + 32; $t23 = unpack('P', $__hbM, $t21)[1]; if ($t22 + 8 > $__hbN) __oob($t22);
__st64($__hbM, $t22, $t23);
$t24 = $l4; if ($t24 + 8 > $__hbN) __oob($t24);
$t25 = $l4 + 24; $t26 = unpack('P', $__hbM, $t24)[1]; if ($t25 + 8 > $__hbN) __oob($t25);
__st64($__hbM, $t25, $t26);
f1780($l5, ($l4 + 24) & 0xFFFFFFFF, $l0);
f2520($l3, $l5);
$__hbG0 = ($l4 + 48) & 0xFFFFFFFF;
}

